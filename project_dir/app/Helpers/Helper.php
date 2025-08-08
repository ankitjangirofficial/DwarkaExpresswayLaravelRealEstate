<?php
namespace App\Helpers;
use App\Models\Admin_setting;
use App\Models\Business_category;
use App\Models\Admin;
use App\Models\Blog_post;
use App\Models\Enquiry;
use App\Models\General_query;
use App\Models\Tag;
use App\Models\Creator_setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
class Helper
{
    
    public static function get_admin_info()
    {
        $data = Admin_setting::first();
        return $data;
    }
    
    public static function checkDateArray($currentStartDate, $currentEndDate, $startDate, $endDate){
        foreach($currentStartDate as $key => $vs){
            $start = strtotime($vs);
            $end = strtotime($currentEndDate[$key]);
            $checkstart = strtotime($startDate);
            $checkend = strtotime($endDate);
            if($checkstart >= $start && $checkstart <= $end){
                return true;
            }else{
                continue;
            }
        }
        return false;
    }

    
    public static function number_format_short( $n, $precision = 1 ) {
    	if ($n < 900) {
    		// 0 - 900
    		$n_format = number_format($n, $precision);
    		$suffix = '';
    	} else if ($n < 900000) {
    		// 0.9k-850k
    		$n_format = number_format($n / 1000, $precision);
    		$suffix = 'K';
    	} else if ($n < 900000000) {
    		// 0.9m-850m
    		$n_format = number_format($n / 1000000, $precision);
    		$suffix = 'M';
    	} else if ($n < 900000000000) {
    		// 0.9b-850b
    		$n_format = number_format($n / 1000000000, $precision);
    		$suffix = 'B';
    	} else {
    		// 0.9t+
    		$n_format = number_format($n / 1000000000000, $precision);
    		$suffix = 'T';
    	}
    
      // Remove unecessary zeroes after decimal. "1.0" -> "1"; "1.00" -> "1"
      // Intentionally does not affect partials, eg "1.50" -> "1.50"
    	if ( $precision > 0 ) {
    		$dotzero = '.' . str_repeat( '0', $precision );
    		$n_format = str_replace( $dotzero, '', $n_format );
    	}
    
    	return $n_format . $suffix;
    }
    
    public static function money_format_short($value)
    {
        $amount = $value;
        setlocale(LC_MONETARY, 'en_IN');
        //$amount = money_format('%!i', $amount);
        return $amount;
    }
    
    public static function getCMSPermissionList(){
        $permission = [];
        $permission[] = array(
            'value' => 'title',
            'name' => 'Title',
            'child' => null
            );
        $permission[] = array(
            'value' => 'subtitle',
            'name' => 'Sub-Title',
            'child' => null
            );
        $permission[] = array(
            'value' => 'description',
            'name' => 'Description',
            'child' => null
            );
        $permission[] = array(
            'value' => 'image',
            'name' => 'Image',
            'child' => null
            );
        $permission[] = array(
            'value' => 'box',
            'name' => 'Box',
            'child' => [array(
                'value' => 'box_icon',
                'name' => 'Box Icon',
                ),
                array(
                'value' => 'box_title',
                'name' => 'Box Title',
                ),
                array(
                'value' => 'box_description',
                'name' => 'Box Description',
                )]
            );
        
        return $permission;
    }
}