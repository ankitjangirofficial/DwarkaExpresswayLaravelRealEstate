<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/admin/login', 'App\Http\Controllers\Admin\AdminLoginController@login')->name('admin_login');
Route::post('/admin/loginAttemp', 'App\Http\Controllers\Admin\AdminLoginController@loginAttemp')->name('admin_loginAttemp');
Route::post('/admin/logout', 'App\Http\Controllers\Admin\AdminLoginController@logout')->name('admin_logout');
//Route::get('/admin/register', 'App\Http\Controllers\Admin\AdminLoginController@register')->name('admin_register_505519');
//Route::post('/admin/create_register', 'App\Http\Controllers\Admin\AdminLoginController@create_register')->name('admin_create_register_505519');

Route::group(['namespace' => 'App\Http\Controllers\Admin', 'prefix' => 'admin'], function () {
	
	Route::get('/dashboard', 'AdminController@index')->name('admin_index');
	Route::get('/admin_setting', 'AdminController@setting')->name('admin_setting');
	Route::post('/update_setting', 'AdminController@update_setting')->name('admin_update_setting');
	Route::get('/change_password', 'AdminController@change_password')->name('admin_change_password');
	Route::post('/password/change-password', 'AdminController@create_new_password')->name('admin_create_new_password');
	
	/// Category Management Route....
    Route::any('/project/category_list', 'CategoryController@index')->name('admin_project_category');
    Route::post('/project/create_category', 'CategoryController@create_category')->name('admin_project_create_category');
    Route::post('/project/delete_category', 'CategoryController@delete_category')->name('admin_project_delete_category');
    Route::post('/project/getEditCategoryData', 'CategoryController@getEditCategoryData')->name('admin_project_getEditCategoryData');
    Route::post('/project/edit_category', 'CategoryController@edit_category')->name('admin_project_edit_category');
    Route::post('/project/update_category_status', 'CategoryController@update_category_status')->name('admin_project_update_category_status');
    Route::post('/project/mark_as_featured_category', 'CategoryController@mark_as_featured')->name('admin_category_mark_as_featured');
	
	/// Location Management Route....
    Route::any('/project/location_list', 'LocationController@index')->name('admin_project_location');
    Route::post('/project/create_location', 'LocationController@create_location')->name('admin_project_create_location');
    Route::post('/project/delete_location', 'LocationController@delete_location')->name('admin_project_delete_location');
    Route::post('/project/getEditLocationData', 'LocationController@getEditLocationData')->name('admin_project_getEditLocationData');
    Route::post('/project/edit_location', 'LocationController@edit_location')->name('admin_project_edit_location');
    Route::post('/project/update_location_status', 'LocationController@update_location_status')->name('admin_project_update_location_status');
	
	// slider management......
    Route::any('/slider/slider_list', 'SliderController@index')->name('admin_slider_index');
    Route::post('/slider/create_slider', 'SliderController@create_slider')->name('admin_create_slider');
    Route::post('/slider/update_slider_status', 'SliderController@update_slider_status')->name('admin_update_slider_status');
    Route::post('/slider/delete_slider', 'SliderController@delete_slider')->name('admin_delete_slider');
    Route::post('/slider/getEditSliderData', 'SliderController@getEditSliderData')->name('admin_getEditSliderData');
    Route::post('/slider/edit_slider', 'SliderController@edit_slider')->name('admin_edit_slider');
	
    /// FAQ Topic Management Route....
    Route::any('/faq/all_faq', 'FAQController@index')->name('admin_faq_topic');
    Route::post('/faq/create_topic', 'FAQController@create_topic')->name('admin_faq_create_topic');
    Route::post('/faq/delete_category', 'FAQController@delete_category')->name('admin_faq_delete_category');
    Route::post('/faq/getEditTopicData', 'FAQController@getEditTopicData')->name('admin_faq_getEditTopicData');
    Route::post('/faq/edit_topic', 'FAQController@edit_topic')->name('admin_faq_edit_topic');
    Route::post('/faq/update_topic_status', 'FAQController@update_topic_status')->name('admin_faq_update_topic_status');
    // FAQ Question Management Route....
    Route::any('/faq/question_list/{topic_id}', 'FAQController@question_list')->name('admin_faq_question_list');
    Route::post('/faq/create_question/{topic_id}', 'FAQController@create_question')->name('admin_faq_create_question');
    Route::post('/faq/delete_question', 'FAQController@delete_question')->name('admin_faq_delete_question');
    Route::post('/faq/getEditQuestionData', 'FAQController@getEditQuestionData')->name('admin_faq_getEditQuestionData');
    Route::post('/faq/edit_question', 'FAQController@edit_question')->name('admin_faq_edit_question');
    Route::post('/faq/update_question_status', 'FAQController@update_question_status')->name('admin_faq_update_question_status');
	
	/// Courses Management Route....
    Route::any('/project/all_project', 'ProjectController@index')->name('admin_all_project');
    Route::get('/project/create_project', 'ProjectController@create_project')->name('admin_create_project');
    Route::post('/project/submit_project', 'ProjectController@submit_project')->name('admin_submit_project');
    Route::get('/project/edit_project/{id}', 'ProjectController@edit_project')->name('admin_edit_project');
    Route::post('/project/submit_edit_project/{id}', 'ProjectController@update_project')->name('admin_submit_edit_project');
    Route::post('/project/update_project_status', 'ProjectController@update_project_status')->name('admin_update_project_status');
    Route::post('/project/delete_project', 'ProjectController@delete_project')->name('admin_delete_project');
    Route::post('/project/delete_single_image', 'ProjectController@delete_single_image')->name('admin_project_delete_single_image');
    Route::post('/project/delete_single_amenitie', 'ProjectController@delete_single_amenitie')->name('admin_project_delete_single_amenitie');
    
    /// Blog Management Route....
    Route::any('/blog/blog_list', 'BlogController@index')->name('admin_blog_category');
    Route::post('/blog/create_blog', 'BlogController@create_blog')->name('admin_blog_create_category');
    Route::post('/blog/delete_blog', 'BlogController@delete_blog')->name('admin_blog_delete_category');
    Route::post('/blog/getEditBlogData', 'BlogController@getEditBlogData')->name('admin_blog_getEditCategoryData');
    Route::post('/blog/edit_blog', 'BlogController@edit_blog')->name('admin_blog_edit_category');
    Route::post('/blog/update_blog_status', 'BlogController@update_blog_status')->name('admin_blog_update_category_status');
    
    // Cms management......
    Route::any('/cms/all_cms_pages', 'CmsController@index')->name('admin_cms_index');
    Route::post('/cms/getEditCmsData', 'CmsController@getEditCmsData')->name('admin_getEditCmsData');
    Route::post('/cms/create_cms_home', 'CmsController@create_cms_home')->name('admin_create_cms_home');
    Route::post('/cms/edit_cms', 'CmsController@edit_cms')->name('admin_edit_cms');
    Route::any('/cms/section/{type}', 'CmsController@manage_section')->name('admin_cms_manage_section');
    Route::post('/cms/update_home_meta', 'CmsController@update_home_meta')->name('admin_cms_update_home_meta');

    // partner management.....
    Route::any('/partner/partner_list', 'PartnerController@index')->name('admin_partner_index');
    Route::post('/partner/create_partner', 'PartnerController@create_partner')->name('admin_create_partner');
    Route::post('/partner/update_partner_status', 'PartnerController@update_partner_status')->name('admin_update_partner_status');
    Route::post('/partner/delete_partner', 'PartnerController@delete_partner')->name('admin_delete_partner');
    Route::post('/partner/getEditPartnerData', 'PartnerController@getEditPartnerData')->name('admin_getEditPartnerData');
    Route::post('/partner/edit_partner', 'PartnerController@edit_partner')->name('admin_edit_partner');

    // Contact us Enquiry......
    Route::any('/contact/general_enquiry', 'EnquiryController@general_query')->name('admin_general_query');
    
    // Subscribe us Enquiry......
    Route::any('/subscribe/subscribe_request', 'EnquiryController@subscribe_request')->name('admin_subscribe_request');
    
    /// Testimonial Management Route....
    Route::get('/testimonial', 'TestimonialController@index')->name('admin_testimonial_index');
    Route::post('/testimonial/getTestimonialData', 'TestimonialController@getTestimonialData')->name('admin_getTestimonialData');
    Route::post('/testimonial/create_testimonial', 'TestimonialController@create_testimonial')->name('admin_create_testimonial');
    Route::post('/testimonial/delete_testimonial', 'TestimonialController@delete_testimonial')->name('admin_delete_testimonial');
    Route::post('/testimonial/getEditTestimonialData', 'TestimonialController@getEditTestimonialData')->name('admin_getEditTestimonialData');
    Route::post('/testimonial/edit_testimonial', 'TestimonialController@edit_testimonial')->name('admin_edit_testimonial');
    Route::post('/testimonial/update_testimonial_status', 'TestimonialController@update_testimonial_status')->name('admin_update_testimonial_status');
    
    //Gallery management......
    Route::any('/gallery/all_gallery', 'GalleryController@index')->name('admin_gallery_index');
    Route::post('/gallery/create_gallery', 'GalleryController@create_gallery')->name('admin_create_gallery');
    Route::post('/gallery/update_gallery_status', 'GalleryController@update_gallery_status')->name('admin_update_gallery_status');
    Route::post('/gallery/delete_gallery', 'GalleryController@delete_gallery')->name('admin_delete_gallery');
    Route::post('/gallery/getEditGalleryData', 'GalleryController@getEditGalleryData')->name('admin_getEditGalleryData');
    Route::post('/gallery/edit_gallery', 'GalleryController@edit_gallery')->name('admin_edit_gallery');

	// For CKE File Upload...
    Route::post('/file_upload_ck', 'AdminController@file_upload_ck')->name('admin_file_upload_ck');
});


/// Web Route.....
Route::get('/', 'App\Http\Controllers\HomeController@index')->name('home');
Route::post('/getGalleryData', 'App\Http\Controllers\HomeController@getGalleryData')->name('getGalleryData');
Route::get('/search', 'App\Http\Controllers\HomeController@search')->name('search'); // for search
Route::post('/submitForm/{project_id}', 'App\Http\Controllers\HomeController@submitForm')->name('submitForm'); // for contact us form

Route::get('/project/{slug}', 'App\Http\Controllers\HomeController@project_detail')->name('project_detail');
Route::get('/project-list', 'App\Http\Controllers\HomeController@project_list')->name('project_list');
// subscribe for email
Route::post('/subscribe-newsletter', 'App\Http\Controllers\HomeController@subscribe')->name('subscribe');