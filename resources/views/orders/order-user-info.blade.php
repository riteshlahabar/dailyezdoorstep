<div class="card card-employee-task">
    <div class="card-header">
        <h4 class="card-title">{{__('lang.admin_client_info')}}</h4>
    </div>
    <div class="card-body">
        <div class="transaction-item">
            <div class="d-flex">
                <div class="transaction-percentage">
                    <h6 class="transaction-title">{{__('lang.admin_phone_no')}}</h6>
                    <small>@if($data->user) {{isset($data->user->phone) ? $data->user->phone : '--'}} @else -- @endif</small>
                </div>
            </div>
            <hr>
            <div class="d-flex">
                <div class="transaction-percentage">
                    <h6 class="transaction-title">{{__('lang.admin_name')}}</h6>
                    <small>@if($data->user) {{isset($data->user->name) ? $data->user->name : '--'}} @else -- @endif</small>
                </div>
            </div>
            <hr>
            <div class="d-flex">
                <div class="transaction-percentage">
                    <h6 class="transaction-title">{{__('lang.admin_email')}}</h6>
                    <small>@if($data->user) {{isset($data->user->email) ? $data->user->email : '--'}} @else -- @endif</small>
                </div>
            </div>
            <hr>
            <div class="d-flex">
                <div class="transaction-percentage">
                    <h6 class="transaction-title">{{__('lang.admin_user_wallet_balance')}}</h6>
                    <small>@if($data->user)<a href="{{url('admin/users/wallet/'.$data->user->id)}}" target="_blank">{{\Helpers::currency($total_wallet)}}</a> @else -- @endif</small>
                </div>
            </div>
        </div>
    </div>
</div>