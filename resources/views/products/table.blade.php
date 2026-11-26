<div class="content-body">
    <!-- Striped rows start -->
    <div class="row" id="table-striped">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{__('lang.admin_product_list')}}</h4>
                    <h6 style="float: right;"> <?php if ($products->firstItem() != null) {?> {{__('lang.admin_showing')}} {{ $products->firstItem() }}-{{ $products->lastItem() }} {{__('lang.admin_of')}} {{ $products->total() }} <?php }?></h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{__('lang.admin_image')}}</th>
                                    <th>{{__('lang.admin_name')}}</th>
                                    <th>{{__('lang.admin_price')}}</th>
                                    <th>{{__('lang.admin_discount_price')}}</th>
                                    <th>{{__('lang.admin_min_purchase_qty')}}</th>
                                    @can('update-product-column')
                                    <th>{{__('lang.admin_status')}}</th>
                                    @endcan
                                    <th>{{__('lang.admin_created_at')}}</th>
                                    @canany(['update-product', 'delete-product'])
                                    <th>{{__('lang.admin_table_action')}}</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($products) > 0)
                                @foreach($products as $res)
                                <tr>
                                    <td aria-colindex="2" role="cell" class="">
                                        <span class="b-avatar mr-1 badge-secondary rounded-circle">
                                            <span class="b-avatar-img">
                                                @if($res->image!='')
                                                    <img src="{{asset('/app-assets/images/products/'.$res->image)}}" width="100px" onerror="this.src='{{asset('app-assets/images/no-image.png')}}';">
                                                @else
                                                    <img src="{{asset('/app-assets/images/no-image.png')}}">
                                                @endif
                                            </span>
                                        </span>
                                    </td>
                                    <td>{{ isset($res->name)?$res->name:'--' }}</td>
                                    <td>{{ isset($res->price)?\Helpers::currency($res->price):'--' }}</td>
                                    <td>{{ isset($res->discount_price)?\Helpers::currency($res->discount_price):'--' }}</td>
                                    <td>{{ isset($res->minimum_order_quantity)?$res->minimum_order_quantity:'--' }}</td>
                                    @can('update-product-column')
                                    <td>
                                        @if($res->status == 1)
                                            <a href="{{ url('admin/change-product-status/'.$res->id) }}">
                                            <span class="badge rounded-pill badge-light-primary me-1">{{__('lang.admin_active')}}</span></a>
                                        @else
                                            <a href="{{ url('admin/change-product-status/'.$res->id) }}">
                                                <span class="badge rounded-pill badge-light-warning me-1">{{__('lang.admin_deactive')}}</span></a>
                                        @endif
                                    </td>
                                    @endcan

                                    <td>{{ isset($res->created_at) ? \Helpers::commonDateTimePickerFormate($res->created_at) : '--' }}</td>

                                    @canany(['update-product', 'delete-product','translation-product']) 
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i data-feather="more-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                @can('update-product')
                                                <a class="dropdown-item" href="{{ route('products.edit', $res->id) }}">
                                                    <i data-feather="edit-2" class="me-50"></i>
                                                    <span>{{__('lang.admin_button_edit')}}</span>
                                                </a>
                                                @endcan

                                                @can('translation-product')
                                                <a class="dropdown-item" href="{{ url('admin/products/translation/'.$res->id) }}">
                                                    <i data-feather="type" class="me-50"></i>
                                                    <span>{{__('lang.admin_button_translation')}}</span>
                                                </a>
                                                @endcan

                                                @can('delete-product')
                                                    <a class="dropdown-item" href="#" onclick="showDeleteConfirmation('product' , {{ $res->id }})">
                                                    <i data-feather="trash" class="me-50"></i>
                                                    <span>{{__('lang.admin_button_delete')}}</span>
                                                    </a>
                                                @endcan

                                            </div>
                                        </div>
                                    </td>
                                    @endcanany
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="9" class="recordnotfound"><span>{{__('lang.admin_message_no_result_found')}}</span></td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="pagination" style="float: right;">
                        {{$products->withQueryString()->links('pagination::bootstrap-4')}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Striped rows end -->
</div>
