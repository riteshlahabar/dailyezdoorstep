<!-- Basic table -->
<section id="responsive-datatable">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header border-bottom">
                    <h4 class="card-title">{{__('lang.admin_banner_list')}}</h4>
                    <h6 style="float: right;"> <?php if ($data->firstItem() != null) {?> {{__('lang.admin_showing')}} {{ $data->firstItem() }}-{{ $data->lastItem() }} {{__('lang.admin_of')}} {{ $data->total() }} <?php }?></h6>
                </div>
                <div class="card-datatable">
                    <table class="dt-responsive table">
                        <thead>
                            <tr>
                                <th>{{__('lang.admin_image')}}</th>
                                <th>{{__('lang.admin_type')}}</th>
                                <th>{{__('lang.admin_title')}}</th>
                                <th>{{__('lang.admin_subtitle')}}</th>
                                @can('update-banner-status')
                                <th>{{__('lang.admin_status')}}</th>
                                @endcan

                                @canany(['update-banner','delete-banner','banner-translation'])
                                <th>{{__('lang.admin_table_action')}}</th>
                                @endcanany
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($data) > 0)
                            @foreach($data as $res)
                            <tr>
                                <td aria-colindex="2" role="cell" class=""><span class="b-avatar mr-1 badge-secondary rounded-circle"><span class="b-avatar-img">
                                    @if($res->image!='')
                                        <img src="{{asset('/app-assets/images/banners/'.$res->image)}}" width="100px" onerror="this.src='{{asset('app-assets/images/no-image.png')}}';">
                                    @else
                                        <img src="{{asset('/app-assets/images/no-image.png')}}">
                                    @endif
                                </span></span></td>
                                <td style="text-transform: capitalize">{{ isset($res->banner_type)?$res->banner_type:'--' }}</td>
                                <td>{{ isset($res->title)?$res->title:'--' }}</td>
                                <td>{{ isset($res->sub_title)?$res->sub_title:'--' }}</td>
                                @can('update-banner-status')
                                <td>
                                    @if($res->status == 1)
                                    <a href="{{ url('admin/change-banner-status/'.$res->id) }}">
                                        <span class="badge rounded-pill badge-light-primary me-1">{{__('lang.admin_active')}}</span></a>
                                    @else
                                    <a href="{{ url('admin/change-banner-status/'.$res->id) }}">
                                        <span class="badge rounded-pill badge-light-warning me-1">{{__('lang.admin_deactive')}}</span></a>
                                    @endif
                                </td>
                                @endcan
                                @canany(['update-banner','delete-banner','banner-translation'])
                                <td>
                                    <div class="dropdown">
                                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i data-feather="more-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">

                                        @can('update-banner')
                                        <a class="dropdown-item" href="{{ route('banners.edit', $res->id) }}">
                                            <i data-feather="edit-2" class="me-50"></i>
                                            <span>{{__('lang.admin_button_edit')}}</span>
                                        </a>
                                        @endcan

                                        @can('banner-translation')
                                        <a class="dropdown-item" href="{{ url('admin/banners/translation/'.$res->id) }}">
                                            <i data-feather="type" class="me-50"></i>
                                            <span>{{__('lang.admin_button_translation')}}</span>
                                        </a>
                                        @endcan

                                        @can('delete-banner')
                                        <a class="dropdown-item" href="#" onclick="showDeleteConfirmation('banner' , {{ $res->id }})">
                                        <i data-feather="trash" class="me-50"></i>
                                        <span>{{__('lang.admin_button_delete')}}</span>
                                        </a>
                                        @endcan
                                    </div>
                                </div></td>
                                @endcanany
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="6" class="recordnotfound"><span>{{__('lang.admin_message_no_result_found')}}</span></td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <div class="pagination" style="float: right;">
                        {{$data->withQueryString()->links('pagination::bootstrap-4')}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>