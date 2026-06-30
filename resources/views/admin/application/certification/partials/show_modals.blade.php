<div class="modal fade" id="commentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Comments</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <div class="modal-body">
            @if(($application->transfers ?? collect())->count())
                <div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>From</th><th>To</th><th>Comment</th><th>Date</th></tr></thead><tbody>
                    @foreach($application->transfers as $transfer)
                        <tr><td>{{ $transfer->from_role ?? '—' }}</td><td>{{ $transfer->to_role ?? '—' }}</td><td>{!! $transfer->comment !!}</td><td>{{ optional($transfer->created_at)->format('d M Y, h:i A') ?: '—' }}</td></tr>
                    @endforeach
                </tbody></table></div>
            @else
                <div class="text-muted">No comments found.</div>
            @endif
        </div></div></div>
</div>

<div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Message To CAB</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <form action="{{ route('application.message.cab', $application->id) }}" method="POST">@csrf
            <div class="modal-body">
                <input type="hidden" name="user_id" value="{{ $application->email }}">
                <div class="form-group"><label>CC Email</label><input type="email" name="cc_email" class="form-control" required></div>
                <div class="form-group"><label>Subject</label><input type="text" name="message_type" class="form-control" required></div>
                <div class="form-group"><label>Message</label><textarea name="message" class="form-control" rows="4" required></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button><button class="btn btn-success" type="submit">Send</button></div>
        </form>
    </div></div>
</div>

<div class="modal fade" id="viewMessageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Messages</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <div class="modal-body">
            @if($messages->count())
                <div class="table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>Subject</th><th>Message</th><th>Date</th></tr></thead><tbody>
                    @foreach($messages as $message)
                        <tr><td>{{ $message->subject ?? '—' }}</td><td>{!! $message->message !!}</td><td>{{ $message->date ?? '—' }}</td></tr>
                    @endforeach
                </tbody></table></div>
            @else
                <div class="text-muted">No messages found.</div>
            @endif
        </div></div></div>
</div>

<div class="modal fade" id="ApprovedStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Approved Status</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <form action="{{ route('application.approved.status', $application->id) }}" method="POST">@csrf
            <div class="modal-body">
                <div class="form-group"><label>Status</label><select name="status" class="form-control" required><option value="Pending">Pending</option><option value="Approved">Approved</option><option value="Not Approved">Not Approved</option></select></div>
                <div class="form-group"><label>Message</label><textarea name="message" class="form-control" rows="3"></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button><button class="btn btn-success" type="submit">Save</button></div>
        </form>
    </div></div>
</div>

<div class="modal fade" id="createInvoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Create Invoice</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
        <form action="{{ route('invoice.store') }}" method="POST">@csrf
            <input type="hidden" name="certification_general_id" value="{{ $application->id }}">
            <div class="modal-body">
                <table class="table table-bordered" id="invoiceTable">
                    <thead><tr><th>Description</th><th>Price</th><th><button type="button" class="btn btn-sm btn-success" id="addRow">+ Add</button></th></tr></thead>
                    <tbody><tr><td><textarea name="description[]" class="form-control"></textarea></td><td><input type="number" name="price[]" class="form-control price" required></td><td><button type="button" class="btn btn-danger removeRow">X</button></td></tr></tbody>
                    <tfoot><tr><td>Grand Total</td><td><input type="text" name="grand_total" id="grandTotal" class="form-control" readonly></td><td></td></tr></tfoot>
                </table>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button><button type="submit" class="btn btn-success">Save</button></div>
        </form>
    </div></div>
</div>

<script>
document.addEventListener('click', function (e) {
    if (e.target && e.target.id === 'addRow') {
        const row = `<tr><td><textarea name="description[]" class="form-control"></textarea></td><td><input type="number" name="price[]" class="form-control price" required></td><td><button type="button" class="btn btn-danger removeRow">X</button></td></tr>`;
        document.querySelector('#invoiceTable tbody').insertAdjacentHTML('beforeend', row);
        calculateTotal();
    }
    if (e.target && e.target.classList.contains('removeRow')) {
        e.target.closest('tr').remove();
        calculateTotal();
    }
});

document.addEventListener('input', function (e) {
    if (e.target && e.target.classList.contains('price')) calculateTotal();
});

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.price').forEach(function (input) {
        total += parseFloat(input.value) || 0;
    });
    const gt = document.getElementById('grandTotal');
    if (gt) gt.value = total.toFixed(2);
}
</script>
