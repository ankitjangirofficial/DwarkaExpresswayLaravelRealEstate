<style>
.overlay{
    display: none;
    position: fixed;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: 1051;
    background: rgba(255,255,255,0.8) url('{{asset('/admin_image/image')}}/{{Helper::get_admin_info()->profile_logo}}') center no-repeat; /*rotating-balls-spinner.svg*/
    background-size: 300px auto;
}
/* Turn off scrollbar when body element has the loading class */
body.loading{
    overflow: hidden;   
}
/* Make spinner image visible when body element has the loading class */
body.loading .overlay{
    display: block;
}
</style>
<div class="overlay">
    <div style="text-align:center; top:55%; position:relative; font-size:25px; font-weight:bold;">{{Helper::get_admin_info()->site_name}} Data Loading...</div>
</div>