<!-- Modal for TL -->
<div class="modal fade" id="modalTL" tabindex="-1" aria-labelledby="modalTLLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTLLabel">Add Team Leader To Assessment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Your TL form content here -->
        <form action="{{ route('assessment.user.store') }}" method="POST">
            @csrf
            <input type="hidden" name="assessment_plan_id" id="TL_assessorId">
            <input type="hidden" name="status" value="TL">
            <!-- Input fields -->
            <div class="mb-3">
                <label for="tlInput" class="form-label">Team Leader</label>
                <select name="assessor_name" class="form-control">
                    <option selected disabled>Select Team Leader</option>
                    
                    @foreach ($usersByAuthorization as $user)
                        @if ($user['level'] === 'technical_expert')
                            <option value="{{ $user['name'] }}">{{ $user['name'] }}</option>
                        @endif
                    @endforeach

                </select>
            </div>
            <div class="mb-3">
                <label for="modal_date_from" class="form-label">Date From</label>
                <input type="text" class="form-control" id="TL_date_from" readonly name="date_from">
            </div>
            <div class="mb-3">
                <label for="DateTo" class="form-label">Date To</label>
                <input type="text" class="form-control" id="TL_date_to" readonly name="date_to">
            </div>
            <div class="mb-3">
                <label for="NoDays" class="form-label">No of Days of Assessor</label>
                <input type="text" class="form-control" readonly id="TL_days" name="no_of_days">
            </div>
            <button type="submit" class="btn btn-success">Add Team Leader</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal for TA -->
<div class="modal fade" id="modalTA" tabindex="-1" aria-labelledby="modalTALabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTALabel">Add Technical Assessor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Your TA form content here -->
        <form action="{{ route('assessment.user.store') }}" method="POST">
            @csrf
            <input type="hidden" name="assessment_plan_id" id="TA_assessorId">
            <input type="hidden" name="status" value="TA">
            <!-- Input fields -->
            <div class="mb-3">
                <label for="tlInput" class="form-label">Technical Assessor</label>
                <select name="assessor_name" class="form-control">
                    <option selected disabled>Select Technical Assessor</option>
                    
                    @foreach ($usersByAuthorization as $user)
    @if ($user['level'] === 'technical_assessor')
        <option value="{{ $user['name'] }}">{{ $user['name'] }}</option>
    @endif
@endforeach

                </select>
            </div>
            <div class="mb-3">
                <label for="modal_date_from" class="form-label">Date From</label>
                <input type="text" class="form-control" id="TA_date_from" readonly name="date_from">
            </div>
            <div class="mb-3">
                <label for="DateTo" class="form-label">Date To</label>
                <input type="text" class="form-control" id="TA_date_to" readonly name="date_to">
            </div>
            <div class="mb-3">
                <label for="NoDays" class="form-label">No of Days of Assessor</label>
                <input type="text" class="form-control" readonly id="TA_days" name="no_of_days">
            </div>
            <button type="submit" class="btn btn-success">Add Technical Assessor</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal for TE -->
<div class="modal fade" id="modalTE" tabindex="-1" aria-labelledby="modalTELabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTELabel">Add Technical Expert</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Your TE form content here -->
        <form action="{{ route('assessment.user.store') }}" method="POST">
            @csrf
            <input type="hidden" name="assessment_plan_id" id="TE_assessorId">
            <input type="hidden" name="status" value="TE">
            <!-- Input fields -->
            <div class="mb-3">
                <label for="tlInput" class="form-label">Select Technical Expert</label>
                <select name="assessor_name" class="form-control">
                    <option selected disabled>Select Technical Expert</option>
                    @foreach ($usersByAuthorization as $user)
    @if ($user['level'] === 'technical_expert')
        <option value="{{ $user['name'] }}">{{ $user['name'] }}</option>
    @endif
@endforeach

                    
                </select>
            </div>
            <div class="mb-3">
                <label for="modal_date_from" class="form-label">Date From</label>
                <input type="text" class="form-control" id="TE_date_from" readonly name="date_from">
            </div>
            <div class="mb-3">
                <label for="DateTo" class="form-label">Date To</label>
                <input type="text" class="form-control" id="TE_date_to" readonly name="date_to">
            </div>
            <div class="mb-3">
                <label for="NoDays" class="form-label">No of Days of Assessor</label>
                <input type="text" class="form-control" readonly id="TE_days" name="no_of_days">
            </div>
            <button type="submit" class="btn btn-success">Add Technical Expert</button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Modal for Other -->
<div class="modal fade" id="modalOther" tabindex="-1" aria-labelledby="modalOtherLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalOtherLabel">Add Other Assessor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Your TE form content here -->
        <form action="{{ route('assessment.user.store') }}" method="POST">
            @csrf
            <input type="hidden" name="assessment_plan_id" id="Other_assessorId">
            <input type="hidden" name="status" value="Other">
            <!-- Input fields -->
            <div class="mb-3">
                <label for="tlInput" class="form-label">Select Other Assessor</label>
                <select name="assessor_name" class="form-control">
                    <option selected disabled>Select Other Assessor</option> ,  , 
                    @foreach ($usersByAuthorization as $user)
    @if (
        $user['level'] === 'trainee' || 
        $user['level'] === 'observer' || 
        $user['reviewer'] === 'reviewer'
    )
        <option value="{{ $user['name'] }}">{{ $user['name'] }}</option>
    @endif
@endforeach

                    
                </select>
            </div>
            <div class="mb-3">
                <label for="modal_date_from" class="form-label">Date From</label>
                <input type="text" class="form-control" id="Other_date_from" readonly name="date_from">
            </div>
            <div class="mb-3">
                <label for="DateTo" class="form-label">Date To</label>
                <input type="text" class="form-control" id="Other_date_to" readonly name="date_to">
            </div>
            <div class="mb-3">
                <label for="NoDays" class="form-label">No of Days of Assessor</label>
                <input type="text" class="form-control" readonly id="Other_days" name="no_of_days">
            </div>
            <button type="submit" class="btn btn-success">Add Other Assessor</button>
        </form>
      </div>
    </div>
  </div>
</div>