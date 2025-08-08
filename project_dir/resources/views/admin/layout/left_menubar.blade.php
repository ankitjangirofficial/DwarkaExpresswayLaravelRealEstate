<?PHP
    $userData501 = Auth::guard('admin')->user();
    if(!is_null($userData501->permission)){
        $permission501 = json_decode($userData501->permission);
    }else{
        $permission501 = [];
    }
?>
<!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{URL::to('admin/dashboard')}}" class="brand-link navbar-secondary">
      <img src="{{asset('admin_image/image')}}/{{Helper::get_admin_info()->site_logo}}" alt=" Logo" class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light">{{Helper::get_admin_info()->site_name}} Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{asset('admin_image/image')}}/{{Helper::get_admin_info()->profile_logo}}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="{{URL::to('admin/dashboard')}}" class="d-block">{{Auth::guard('admin')->user()->name}}</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
		  <li class="nav-item">
            <a href="{{URL::to('admin/dashboard')}}" class="nav-link <?PHP if(Request::segment(2)=="dashboard"){ echo "active";} ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                {{Helper::get_admin_info()->site_name}} Dashboard
              </p>
            </a>
          </li>
          
          <!--@if($userData501->role_id == 1 || in_array('all_faq',$permission501))-->
           <!--FAQ Menu Start-->
          <!--<li class="nav-item">-->
            <!--<a href="{{URL::to('admin/faq/question_list/13')}}" class="nav-link <?PHP if(Request::segment(3)=="question_list"){ echo "active";} ?>">-->
              <!--<i class="nav-icon fas fa-question-circle"></i>-->
              <!--<p>-->
                <!--FAQ Management-->
              <!--</p>-->
            <!--</a>-->
          <!--</li>-->
           <!--FAQ Menu End-->
          <!--@endif-->
          
            
          <!-- @if($userData501->role_id == 1 || in_array('blog',$permission501))-->
          <!--<li class="nav-item">-->
          <!--  <a href="{{URL::to('admin/blog/blog_list')}}" class="nav-link <?PHP if(Request::segment(3)=="blog_list"){ echo "active";} ?>">-->
          <!--    <i class="nav-icon fas fa-info-circle"></i>-->
          <!--    <p>-->
          <!--      Blog Management-->
          <!--    </p>-->
          <!--  </a>-->
          <!--</li>-->
          <!--@endif-->
		  
		  @if($userData501->role_id == 1 || in_array('project_management',$permission501))
        <!-- CMS Management Menu Start-->
          <li class="nav-item has-treeview <?PHP if(Request::segment(2)=="project"){ echo "menu-open";} ?>">
            <a href="#" class="nav-link <?PHP if(Request::segment(2)=="project"){ echo "active";} ?>">
              <i class="nav-icon fa fa-file"></i>
              <p>
              Project Management
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
                @if($userData501->role_id == 1 || in_array('category',$permission501))
                <li class="nav-item">
                    <a href="{{URL::to('admin/project/category_list')}}" class="nav-link <?PHP if(Request::segment(3)=="category_list"){ echo "active";} ?>">
                        <p>Category Management</p>
                    </a>
                </li>
                @endif
				@if($userData501->role_id == 1 || in_array('location',$permission501))
                <li class="nav-item">
                    <a href="{{URL::to('admin/project/location_list')}}" class="nav-link <?PHP if(Request::segment(3)=="location_list"){ echo "active";} ?>">
                        <p>Location Management</p>
                    </a>
                </li>
                @endif
				@if($userData501->role_id == 1 || in_array('project',$permission501))
                <li class="nav-item">
                    <a href="{{URL::to('admin/project/all_project')}}" class="nav-link <?PHP if(Request::segment(3)=="all_project"){ echo "active";} ?>">
                        <p>Projects Management</p>
                    </a>
                </li>
                @endif
            </ul>
          </li>
          <!-- CMS Management End -->
          @endif
          
           <!-- User Slider Menu Start-->
          <!--@if($userData501->role_id == 1 || in_array('slider',$permission501))-->
          <!--<li class="nav-item">-->
          <!--  <a href="{{URL::to('admin/slider/slider_list')}}" class="nav-link <?PHP if(Request::segment(2)=="slider"){ echo "active";} ?>">-->
          <!--    <i class="nav-icon fas fa-image"></i>-->
          <!--    <p>-->
          <!--      Slider Management-->
          <!--    </p>-->
          <!--  </a>-->
          <!--</li>-->
          <!--@endif-->
          <!-- User Slider Menu End-->
          
          <!--@if($userData501->role_id == 1 || in_array('gallery',$permission501))-->
          <!--<li class="nav-item">-->
          <!--  <a href="{{URL::to('admin/gallery/all_gallery')}}" class="nav-link <?PHP if(Request::segment(3)=="all_gallery"){ echo "active";} ?>">-->
          <!--    <i class="nav-icon fas fa-images"></i>-->
          <!--    <p>-->
          <!--      Gallery Management-->
          <!--    </p>-->
          <!--  </a>-->
          <!--</li>-->
          <!--@endif-->
          
           @if($userData501->role_id == 1 || in_array('general_enquiry',$permission501))
          <li class="nav-item">
            <a href="{{URL::to('admin/contact/general_enquiry')}}" class="nav-link <?PHP if(Request::segment(3)=="general_enquiry"){ echo "active";} ?>">
              <i class="nav-icon fas fa-info-circle"></i>
              <p>
                General Enquiry
              </p>
            </a>
          </li>
          @endif
          
          <!--@if($userData501->role_id == 1 || in_array('subscribe_request',$permission501))-->
          <!--<li class="nav-item">-->
          <!--  <a href="{{URL::to('admin/subscribe/subscribe_request')}}" class="nav-link <?PHP if(Request::segment(3)=="subscribe_request"){ echo "active";} ?>">-->
          <!--    <i class="nav-icon fas fa-info-circle"></i>-->
          <!--    <p>-->
          <!--      Email Subscription-->
          <!--    </p>-->
          <!--  </a>-->
          <!--</li>-->
          <!--@endif-->
          
          @if($userData501->role_id == 1 || in_array('partner_list',$permission501))
          <li class="nav-item">
            <a href="{{URL::to('admin/partner/partner_list')}}" class="nav-link <?PHP if(Request::segment(3)=="partner_list"){ echo "active";} ?>">
              <i class="nav-icon fas fa-list"></i>
              <p>
                Our Partner
              </p>
            </a>
          </li>
          @endif
          
            
          @if($userData501->role_id == 1 || in_array('testimonial',$permission501))
          <li class="nav-item">
            <a href="{{URL::to('admin/testimonial')}}" class="nav-link <?PHP if(Request::segment(2)=="testimonial"){ echo "active";} ?>">
              <i class="nav-icon fas fa-quote-left"></i>
              <p>
                Testimonial Management
              </p>
            </a>
          </li>
          @endif
          
          @if($userData501->role_id == 1 || in_array('cms',$permission501))
        <!-- CMS Management Menu Start-->
          <li class="nav-item has-treeview <?PHP if(Request::segment(2)=="cms"){ echo "menu-open";} ?>">
            <a href="#" class="nav-link <?PHP if(Request::segment(2)=="cms"){ echo "active";} ?>">
              <i class="nav-icon fa fa-file"></i>
              <p>
              CMS Management
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
                @if($userData501->role_id == 1 || in_array('all_cms_pages',$permission501))
                <li class="nav-item">
                    <a href="{{URL::to('admin/cms/all_cms_pages')}}" class="nav-link <?PHP if(Request::segment(3)=="all_cms_pages"){ echo "active";} ?>">
                        <p>CMS Pages</p>
                    </a>
                </li>
                @endif
            </ul>
          </li>
          <!-- CMS Management End -->
          @endif
		  
		  @if($userData501->role_id == 1 || in_array('admin_setting',$permission501))
          <li class="nav-header">Setting Menu</li>
          <li class="nav-item">
            <a href="{{URL::to('admin/admin_setting')}}" class="nav-link <?PHP if(Request::segment(2)=="admin_setting"){ echo "active";} ?>">
              <i class="nav-icon fas fa-cog"></i>
              <p>
                Settings
              </p>
            </a>
          </li>
          @endif
          <li class="nav-header">LABELS</li>
          @if($userData501->role_id == 1 || in_array('change_password',$permission501))
          <li class="nav-item">
            <a href="{{URL::to('admin/change_password')}}" class="nav-link <?PHP if(Request::segment(2)=="change_password"){ echo "active";} ?>">
              <i class="nav-icon far fa-circle text-warning"></i>
              <p>
                Change Password
              </p>
            </a>
          </li>
          @endif
          <li class="nav-item">
		  <a class="nav-link" href="{{URL::to('admin/logout')}}"
				   onclick="event.preventDefault();
								 document.getElementById('logout-form').submit();">
					<i class="nav-icon far fa-circle text-danger"></i>
					<p>{{ __('Logout') }}</p>
				</a>

				<form id="logout-form" action="{{URL::to('admin/logout')}}" method="POST" style="display: none;">
					@csrf
				</form>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>