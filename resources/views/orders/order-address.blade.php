<div class="card card-employee-task">
    <div class="card-header">
        <h4 class="card-title">{{__('lang.admin_delivery_address')}}</h4>
    </div>
    <div class="card-body">
        <div class="transaction-item">
            <div class="d-flex">
                <div class="transaction-percentage">
                    <h6 class="transaction-title">{{__('lang.admin_note')}}</h6>
                    <small>{{($data->delivery_address)?$data->delivery_address->note:'--'}}</small>
                </div>
            </div>
            <hr>
            <div class="d-flex">
                <div class="transaction-percentage">
                    <h6 class="transaction-title">{{__('lang.admin_address')}}</h6>
                    <small>{{($data->delivery_address)?$data->delivery_address->google_address:'--'}}</small>
                </div>
            </div>
            <hr>
            <div class="d-flex">
                <div class="transaction-percentage">
                    <h6 class="transaction-title">{{__('lang.admin_zip_code')}}</h6>
                    <small>{{($data->delivery_address)?$data->delivery_address->zipcode:'--'}}</small>
                </div>
            </div>
            <hr>
            <div class="d-flex">
                <div class="transaction-percentage">
                    <h6 class="transaction-title">{{__('lang.admin_type')}}</h6>
                    <small>{{($data->delivery_address)?$data->delivery_address->type:'--'}}</small>
                </div>
            </div>
            <hr>
            <div class="d-flex">
                <div class="transaction-percentage">
                    <h6 class="transaction-title">{{__('lang.admin_city')}}</h6>
                    <small>{{($data->delivery_address)?$data->delivery_address->city:'--'}} ({{($data->delivery_address)?$data->delivery_address->country:'--'}})</small>
                </div>
            </div>
            <!-- <hr>
            <div class="d-flex">
                <div class="transaction-percentage">
                    <h6 class="transaction-title">Country</h6>
                    <small>{{($data->delivery_address)?$data->delivery_address->country:'--'}}</small>
                </div>
            </div> -->
        </div>
    </div>
</div>