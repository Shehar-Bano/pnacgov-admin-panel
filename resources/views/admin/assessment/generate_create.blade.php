@extends('admin.layouts.adminlayout')
@section('main-content')
@section('title', 'Assessment Generate')
@section('style')

@endsection

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            {{-- @can('create cab cycle')
            <div class="">
                <a href="{{ route('cab-cycle.create') }}" class="btn btn-success float-right">New CAB Cycle</a>
        </div>
        @endcan --}}
        <div class="row mb-1">
            <div class="col-sm-6">
                {{-- <h4 class="m-0">Assessment</h6> --}}
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">

    <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row justify-content-center">
            <div class="float-right mb-2" style="">
                <button onclick="downloadInvoicePDF()" class="btn btn-success">Download PDF</button>
            </div>
            <div id="invoiceDownload" class="col-12">

                <div class="border p-4" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ccc; padding-bottom: 10px;">
                    <!-- Left Side Text -->
                    <div style="max-width: 70%;">
                        <h5 style="margin: 0; font-weight: bold;">PAKISTAN NATIONAL ACCREDITATION COUNCIL</h5>
                        <small style="margin: 0;">
                            Ground Floor, S&T Building, 1-Constitution Avenu, Sector G-5/2, Islamabad<br>
                            Ph: 051-9222335, Fax: 051-9209510
                        </small>
                    </div>

                    <!-- Right Side Logo -->
                    <div style="max-width: 25%;">
                        <img src="{{ asset('images/pnac2.png') }}" alt="PNAC Logo" style="width: 150px;">
                    </div>
                </div>

                {{-- @dd($invoice->general) --}}
                {{-- <div class="card"> --}}

                    <div class="border">
                        <div class="p-3">
                            <h5 class="text-success">Tax Invoice</h5>
                            <h6>Invoice To</h6>
                        </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-6">
                                <span>{{ $user->name ?? 'Mr. Asif Sohail Jafri (QMD)' }}</span>
                            </div>
                            <div class="form-group col-6">
                                <span><b>Date:</b> {{ $certGeneral->created_at }}</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-6">
                                <span>{{ $invoice->general->cab_name ?? 'no data' }}</span>
                            </div>
                            <div class="form-group col-6">
                                <span><b>Ref No:</b> {{ $certGeneral->reference_no ?? 'no data' }}</span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-6">
                                <span>{{ $certGeneral->ntn_ftn ?? 'no data' }}</span>
                            </div>
                            <div class="form-group col-6">
                                <span><b>Invoice No:</b> {{ $firstInvoice->invoice_no ?? '' }}</span>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>

                    <!-- /.card-header -->
                    {{-- <div class="card-body"> --}}
                        <table id="" class="table table-bordered">
                            <thead>
                                <tr class="bg-success text-white">
                                    <th class="text-center">S#</th>
                                    {{-- <th>Title</th> --}}
                                    <th>Description</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($invoices as $key => $invoice)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{!! $invoice->description !!}</td>
                                        <td>{{ $invoice->price }}</td>
                                    </tr>
                                    @endforeach
                                    <tr>
                                        {{-- <td></td> --}}
                                        <td class="text-center" colspan="2"><b>Grand Total</b></td>
                                        <td class="bg-gray"><b>{{ $invoice->grand_total }}</b></td>
                                    </tr>
                            </tbody>
                        </table>


                        <div class="mt-2 p-2">
                            <h6>Details of Payment</h6>
                        </div>
                        <div class="mt-2 border p-2">
                            <small>
                                <p>i. Payment of Assessment should be made through cross cheque in the name of "Pakistan National Accreditation
                                    Council",Islamabad
                                    ii. A Separate cheque may be issued for 16% GST in the name of RTO, Islamabad.
                                    iii. As per PNAC's Policy, Payment on account of Traveling should be made directly to Lead Assessor /Technical Assessor's/Technical
                                    Expert's through cross Cheque (if personal car involed) and copy of acknowledgement sent to PNAC. Cash payment may be
                                    discourged except some unavoidable cirmcumstance.
                                    iv. At least 4 star hotel accomdation with meals/air tickets (if involve)/pick & drop (back & forth from home/hotel/airport etc to the
                                    permises). In case vehicale to be used for pick & drop Decent cars should be arranged by CAB.
                                    v. Please mention reference of our invoice againts each payment.
                                    vi. The payment againts the said invoice is not received within one month of the assessment, the CAB will be suspended without any
                                    notice.it will be purely responsiblity of CAB to keep track of the last date of payment. Further, no refund on cancellation of
                                    Assessment will be made to CAB.
                                    vii. Contact Person: Accounts officer, PNAC 051-9222335,Email: ao@pnac.gov.pk
                                    viii. Tax exemption/Fee Tax Number is 9010046-2, Income Tax exemption certificate (if required) may be download from PNAC Website
                                    www.pnac.gov.pk.
                                    ix. STRN. 3277876122773
                                </p>
                            </small>
                        </div>

                        <div class="mb-4 p-2">
                            <b>Note: </b> This is system generated invoice no signature required.
                        </div>
                    {{-- </div> --}}
                    <!-- /.card-body -->
                {{-- </div> --}}
            </div>

            <!-- /.col -->
        </div>
        <!-- /.row -->
        <!-- /.row -->
    </div>
    <!--/. container-fluid -->
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->
@endsection
@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://raw.githack.com/eKoopmans/html2pdf/master/dist/html2pdf.bundle.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
    // function downloadInvoicePDF() {
    //     const element = document.getElementById('invoiceDownload');

    //     html2pdf().from(element).set({
    //         margin: 0.5,
    //         filename: 'invoice.pdf',
    //         image: { type: 'jpeg', quality: 0.98 },
    //         html2canvas: { scale: 2 },
    //         jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    //     }).save();
    // }

    async function downloadInvoicePDF() {
        const element = document.getElementById('invoiceDownload');

        // Create canvas image of HTML
        const canvas = await html2canvas(element, {
            scale: 3,
            useCORS: true
        });

        const imgData = canvas.toDataURL('image/jpeg', 1.0);

        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF('p', 'pt', 'a4');

        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = (canvas.height * pdfWidth) / canvas.width;

        // Add watermark (optional)
        pdf.setFontSize(30);
        pdf.setTextColor(200);
        pdf.text('CONFIDENTIAL', pdfWidth / 2, pdfHeight / 2, {
            angle: 45,
            align: 'center'
        });

        // Add image on top (full content)
        pdf.addImage(imgData, 'JPEG', 0, 0, pdfWidth, pdfHeight);

        // Save PDF
        pdf.save('invoice.pdf');
    }


</script>


@endsection
