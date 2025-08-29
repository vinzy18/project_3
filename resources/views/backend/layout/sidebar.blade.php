<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">
            <?php
            use App\Models\MenuManager;
            use Spatie\Permission\Models\Permission;

            $user = auth()->user();
            $header = MenuManager::where('tipe_menu', 'HEAD')->orderBy('menu_id', 'asc')->get();

            foreach ($header as $head) {
                $permission = Permission::find($head->permission_id);
                if (empty($head->link_menu)) {
                    if ($user->hasPermissionTo($permission->name)) { ?>
                        <li>
                            <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                                <i class="{{ $head->icon_menu }}" style="font-size: 26px;"></i>
                                <span class="nav-text">{{ $head->name ?? null }}</span>
                            </a>
                            <ul aria-expanded="false">
                                <?php
                                $sub_menu = MenuManager::where('tipe_menu', 'SUBMENU')->where('parent_menu_id', $head->id)->orderBy('menu_id', 'asc')->get();
                                foreach ($sub_menu as $menu) {
                                    $permission_sub = Permission::find($menu->permission_id);
                                    if (empty($menu->link_menu)) { 
                                        if ($user->hasPermissionTo($permission_sub->name)) { ?>
                                            <li class="">
                                                <a class="has-arrow" href="javascript:void(0);" aria-expanded="true">{{ $menu->name }}</a>
                                                <ul aria-expanded="false" class="mm-collapse" style="">
                                                    <?php
                                                    $sub_menu2 = MenuManager::where('tipe_menu', 'SUBMENU2')->where('parent_menu_id', $menu->id)->orderBy('menu_id', 'asc')->get();
                                                    foreach ($sub_menu2 as $menu2) {
                                                        $permission_menu = Permission::find($menu2->permission_id);
                                                        if ($user->hasPermissionTo($permission_menu->name)) { ?>
                                                            <li><a href="{{ route($menu2->link_menu) }}">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $menu2->name }}</a></li>
                                                            <?php
                                                        }
                                                    } ?>
                                                </ul>
                                            </li>
                                        <?php
                                        }
                                    } else {
                                        $permission_menu = Permission::find($menu->permission_id);
                                        if ($user->hasPermissionTo($permission_menu->name)) { ?>
                                            <li><a href="{{ route($menu->link_menu) }}">{{ $menu->name }}</a></li>
                                            <?php
                                        }
                                    }
                                } ?>
                            </ul>
                        </li>
                    <?php
                    }
                } else {
                    if ($user->hasPermissionTo($permission->name)) { ?>
                        <li>
                            <a href="{{ route($head->link_menu) }}" class="ai-icon" aria-expanded="false">
                                <i class="{{ $head->icon_menu }}" style="font-size: 26px;"></i>
                                <span class="nav-text">{{ $head->name }}</span>
                            </a>
                        </li>
                        <?php
                    }
                }
            }
            ?>
            {{-- <li>
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-id-card"></i>
                    <span class="nav-text">Ticket<span class="badge badge-xs badge-danger ms-2">New</span></span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="create-ticket.html">Create Ticket</a></li>
                    <li><a href="all-ticket.html">All Ticket</a></li>
                </ul>
            </li>
            <li>
                <a class="has-arrow ai-icon" href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-381-id-card-4"></i>
                    <span class="nav-text">Customers <span class="badge badge-xs badge-danger ms-2">New</span></span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="customers-list.html">Customers List</a></li>
                    <li><a href="chat.html">Chat</a></li>
                </ul>
            </li>
            <li>
                <a class="has-arrow ai-icon"  href="javascript:void(0);" aria-expanded="false">
                <i class="flaticon-monitor"></i>
                    <span class="nav-text">Apps</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="app-profile.html">Profile</a></li>
                        <li><a href="edit-profile.html">Edit Profile</a></li>
                    <li><a class="has-arrow"  href="javascript:void(0);" aria-expanded="false">Email</a>
                        <ul aria-expanded="false">
                            <li><a href="email-compose.html">Compose</a></li>
                            <li><a href="email-inbox.html">Inbox</a></li>
                            <li><a href="email-read.html">Read</a></li>
                        </ul>
                    </li>
                    <li><a href="app-calender.html">Calendar</a></li>
                    <li><a class="has-arrow"  href="javascript:void(0);" aria-expanded="false">Shop</a>
                        <ul aria-expanded="false">
                            <li><a href="ecom-product-grid.html">Product Grid</a></li>
                            <li><a href="ecom-product-list.html">Product List</a></li>
                            <li><a href="ecom-product-detail.html">Product Details</a></li>
                            <li><a href="ecom-product-order.html">Order</a></li>
                            <li><a href="ecom-checkout.html">Checkout</a></li>
                            <li><a href="ecom-invoice.html">Invoice</a></li>
                            <li><a href="ecom-customers.html">Customers</a></li>
                        </ul>
                    </li>
                </ul>
            </li>
            <li><a class="has-arrow ai-icon"  href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-bar-chart-1"></i>
                    <span class="nav-text">Charts</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="chart-flot.html">Flot</a></li>
                    <li><a href="chart-morris.html">Morris</a></li>
                    <li><a href="chart-chartjs.html">Chartjs</a></li>
                    <li><a href="chart-chartist.html">Chartist</a></li>
                    <li><a href="chart-sparkline.html">Sparkline</a></li>
                    <li><a href="chart-peity.html">Peity</a></li>
                </ul>
            </li>
            <li><a class="has-arrow ai-icon"  href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-web"></i>
                    <span class="nav-text">Bootstrap</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="ui-accordion.html">Accordion</a></li>
                    <li><a href="ui-alert.html">Alert</a></li>
                    <li><a href="ui-badge.html">Badge</a></li>
                    <li><a href="ui-button.html">Button</a></li>
                    <li><a href="ui-modal.html">Modal</a></li>
                    <li><a href="ui-button-group.html">Button Group</a></li>
                    <li><a href="ui-list-group.html">List Group</a></li>
                    <li><a href="ui-media-object.html">Media Object</a></li>
                    <li><a href="ui-card.html">Cards</a></li>
                    <li><a href="ui-carousel.html">Carousel</a></li>
                    <li><a href="ui-dropdown.html">Dropdown</a></li>
                    <li><a href="ui-popover.html">Popover</a></li>
                    <li><a href="ui-progressbar.html">Progressbar</a></li>
                    <li><a href="ui-tab.html">Tab</a></li>
                    <li><a href="ui-typography.html">Typography</a></li>
                    <li><a href="ui-pagination.html">Pagination</a></li>
                    <li><a href="ui-grid.html">Grid</a></li>

                </ul>
            </li>
            <li><a class="has-arrow ai-icon"  href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-plugin"></i>
                    <span class="nav-text">Plugins</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="uc-select2.html">Select 2</a></li>
                    <li><a href="uc-nestable.html">Nestedable</a></li>
                    <li><a href="uc-noui-slider.html">Noui Slider</a></li>
                    <li><a href="uc-sweetalert.html">Sweet Alert</a></li>
                    <li><a href="uc-toastr.html">Toastr</a></li>
                    <li><a href="map-jqvmap.html">Jqv Map</a></li>
                    <li><a href="uc-lightgallery.html">Light Gallery</a></li>
                </ul>
            </li>
            <li><a href="widget-basic.html" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-admin"></i>
                    <span class="nav-text">Widget</span>
                </a>
            </li>
            <li><a class="has-arrow ai-icon"  href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-contract"></i>
                    <span class="nav-text">Forms</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="form-element.html">Form Elements</a></li>
                    <li><a href="form-wizard.html">Wizard</a></li>
                    <li><a href="ck-editor.html">CkEditor</a></li>
                    <li><a href="form-pickers.html">Pickers</a></li>
                    <li><a href="form-validation-jquery.html">Jquery Validate</a></li>
                </ul>
            </li>
            <li><a class="has-arrow ai-icon"  href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-table"></i>
                    <span class="nav-text">Table</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="table-bootstrap-basic.html">Bootstrap</a></li>
                    <li><a href="table-datatable-basic.html">Datatable</a></li>
                </ul>
            </li>
            <li><a href="reports.html" class="ai-icon" aria-expanded="false">
                    <i class="flaticon-381-list"></i>
                    <span class="nav-text">Report <span class="badge badge-xs badge-danger ms-2">New</span></span>
                </a>
            </li>
            <li><a class="has-arrow ai-icon"  href="javascript:void(0);" aria-expanded="false">
                    <i class="flaticon-newsletter"></i>
                    <span class="nav-text">Pages</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="page-register.html">Register</a></li>
                    <li><a href="page-login.html">Login</a></li>
                    <li><a class="has-arrow"  href="javascript:void(0);" aria-expanded="false">Error</a>
                        <ul aria-expanded="false">
                            <li><a href="page-error-400.html">Error 400</a></li>
                            <li><a href="page-error-403.html">Error 403</a></li>
                            <li><a href="page-error-404.html">Error 404</a></li>
                            <li><a href="page-error-500.html">Error 500</a></li>
                            <li><a href="page-error-503.html">Error 503</a></li>
                        </ul>
                    </li>
                    <li><a href="page-lock-screen.html">Lock Screen</a></li>
                </ul>
            </li> --}}
        </ul>
        @can('can_export_excel')
            <div class="plus-box">
                <p class="fs-15 font-w500 mb-1">Get summary report now</p>
                <a class="text-white fs-26" href="javascript:void(0);" data-bs-toggle="modal"
                    data-bs-target="#modalExport"><i class="las la-long-arrow-alt-right"></i></a>
            </div>
        @endcan
    </div>
</div>

@can('can_export_excel')
    {{-- Modal Export --}}
    <div id="modalExport" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formExport" action="{{ route('export.data') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Export Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="control-label">Period</label>
                            <input class="form-control input-limit-datepicker required" type="text" name="period"
                                id="period" value="<?= date('m/d/Y') ?> - <?= date('m/d/Y') ?>">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Export Type</label>
                            <select name="report_type" id="report_type" class="form-control required">
                                <option value="">Select Export Type</option>
                                @can('mdc_export_ticket')
                                    <option value="ticket">Ticket</option>
                                @endcan
                                @can('mdc_export_service_report')
                                    <option value="service_report">Service Report</option>
                                @endcan
                                @can('export_hoc')
                                    <option value="hoc">HOC</option>
                                @endcan
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary light" id="btn_export">Export</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan
