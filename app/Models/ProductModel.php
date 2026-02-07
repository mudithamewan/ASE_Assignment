<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\VarDumper\VarDumper;

class ProductModel extends Model
{
    use HasFactory;

    public function get_product_types()
    {
        $data = DB::table('master_product_types')
            ->select(
                'master_product_types.*',
                'in_user.*',
                DB::raw('up_user.su_name AS update_user')
            )
            ->join('system_users as in_user', 'in_user.su_id', '=', 'master_product_types.mpt_inserted_by')
            ->leftJoin('system_users as up_user', 'up_user.su_id', '=', 'master_product_types.mpt_updated_by')
            ->where('master_product_types.mpt_status', 1)
            ->orderByDesc('master_product_types.mpt_inserted_date')
            ->get();


        return $data;
    }

    public function get_active_product_types()
    {
        $data = DB::table('master_product_types')
            ->join('system_users', 'system_users.su_id', '=', 'master_product_types.mpt_inserted_by')
            ->where('master_product_types.mpt_status', 1)
            ->where('master_product_types.mpt_is_active', 1)
            ->select('*')
            ->orderByDesc('master_product_types.mpt_name')
            ->get();

        return $data;
    }

    public function get_product_type_details_by_id($ID)
    {
        $data = DB::table('master_product_types')
            ->join('system_users', 'system_users.su_id', '=', 'master_product_types.mpt_inserted_by')
            ->where('master_product_types.mpt_id', $ID)
            ->select('*')
            ->first();

        return $data;
    }

    public function get_gades()
    {
        $data = DB::table('master_levels')
            ->select(
                'master_levels.*',
                'in_user.*',
                DB::raw('up_user.su_name AS update_user')
            )
            ->join('system_users as in_user', 'in_user.su_id', '=', 'master_levels.ml_inserted_by')
            ->leftJoin('system_users as up_user', 'up_user.su_id', '=', 'master_levels.ml_updated_by')
            ->where('master_levels.ml_status', 1)
            ->orderBy('master_levels.ml_inserted_date', 'DESC')
            ->get();

        return $data;
    }

    public function get_active_gades()
    {
        $data = DB::table('master_levels')
            ->join('system_users', 'system_users.su_id', '=', 'master_levels.ml_inserted_by')
            ->where('master_levels.ml_status', 1)
            ->where('master_levels.ml_is_active', 1)
            ->select('*')
            ->orderByDesc('master_levels.ml_name')
            ->get();

        return $data;
    }

    public function get_level_details_by_id($ID)
    {
        $data = DB::table('master_levels')
            ->join('system_users', 'system_users.su_id', '=', 'master_levels.ml_inserted_by')
            ->where('master_levels.ml_id', $ID)
            ->select('*')
            ->first();

        return $data;
    }

    public function get_tags()
    {
        $data = DB::table('master_tags')
            ->select(
                'master_tags.*',
                'in_user.*',
                DB::raw('up_user.su_name AS update_user')
            )
            ->join('system_users as in_user', 'in_user.su_id', '=', 'master_tags.mt_inserted_by')
            ->leftJoin('system_users as up_user', 'up_user.su_id', '=', 'master_tags.mt_updated_by')
            ->where('master_tags.mt_status', 1)
            ->orderByDesc('master_tags.mt_inserted_date')
            ->get();


        return $data;
    }

    public function get_active_tags()
    {
        $data = DB::table('master_tags')
            ->join('system_users', 'system_users.su_id', '=', 'master_tags.mt_inserted_by')
            ->where('master_tags.mt_status', 1)
            ->where('master_tags.mt_is_active', 1)
            ->select('*')
            ->orderByDesc('master_tags.mt_name')
            ->get();

        return $data;
    }

    public function get_tag_details_by_id($ID)
    {
        $data = DB::table('master_tags')
            ->join('system_users', 'system_users.su_id', '=', 'master_tags.mt_inserted_by')
            ->where('master_tags.mt_id', $ID)
            ->select('*')
            ->first();


        return $data;
    }

    public function get_categories()
    {
        $data = DB::table('master_categories')
            ->select(
                'master_categories.*',
                'in_user.*',
                DB::raw('up_user.su_name AS update_user')
            )
            ->join('system_users as in_user', 'in_user.su_id', '=', 'master_categories.mc_inserted_by')
            ->leftJoin('system_users as up_user', 'up_user.su_id', '=', 'master_categories.mc_updated_by')
            ->where('master_categories.mc_status', 1)
            ->orderByDesc('master_categories.mc_inserted_date')
            ->get();


        return $data;
    }

    public function get_active_categories()
    {
        $data = DB::table('master_categories')
            ->join('system_users', 'system_users.su_id', '=', 'master_categories.mc_inserted_by')
            ->where('master_categories.mc_status', 1)
            ->where('master_categories.mc_is_active', 1)
            ->select('*')
            ->orderBy('master_categories.mc_name')
            ->get();

        return $data;
    }

    public function get_category_details_by_id($ID)
    {
        $data = DB::table('master_categories')
            ->join('system_users', 'system_users.su_id', '=', 'master_categories.mc_inserted_by')
            ->where('master_categories.mc_status', 1)
            ->where('master_categories.mc_id', $ID)
            ->select('*')
            ->first();

        return $data;
    }

    public function get_sub_categories()
    {
        $data = DB::table('master_sub_categories')
            ->join('master_categories', 'master_categories.mc_id', '=', 'master_sub_categories.msc_mc_id')
            ->join('system_users as in_user', 'in_user.su_id', '=', 'master_sub_categories.msc_inserted_by')
            ->leftJoin('system_users as up_user', 'up_user.su_id', '=', 'master_sub_categories.msc_updated_by')
            ->where('master_sub_categories.msc_status', 1)
            ->select(
                'master_sub_categories.*',
                'master_categories.*',
                'in_user.*',
                DB::raw('up_user.su_name AS updated_user')
            )
            ->get();

        return $data;
    }

    public function get_sub_category_details_by_id($ID)
    {
        $data = DB::table('master_sub_categories')
            ->join('master_categories', 'master_categories.mc_id', '=', 'master_sub_categories.msc_mc_id')
            ->join('system_users', 'system_users.su_id', '=', 'master_sub_categories.msc_inserted_by')
            ->where('master_sub_categories.msc_id', $ID)
            ->select('*')
            ->first();

        return $data;
    }

    public function get_sub_category_by_search($TEXT, $MPT_ID)
    {
        $result = DB::table('master_sub_categories')
            ->select('*')
            ->where('msc_status', 1)
            ->where('msc_is_active', 1)
            ->where('msc_mc_id', $MPT_ID)
            ->whereRaw('LOWER(msc_name) LIKE ?', ['%' . strtolower($TEXT) . '%'])
            ->get();

        return $result;
    }

    public function get_book_formats()
    {
        $data = DB::table('master_packing_types')
            ->where('master_packing_types.mpact_status', 1)
            ->select('*')
            ->get();

        return $data;
    }

    public function get_product_details($P_ID)
    {

        $data = DB::table('products')
            ->leftJoin('product_documents', function ($join) {
                $join->on('product_documents.pd_p_id', '=', 'products.p_id')
                    ->where('product_documents.pd_status', 1);
            })
            ->join('organizations', 'organizations.o_id', '=', 'products.p_supplier_id')
            ->join('master_product_types', 'master_product_types.mpt_id', '=', 'products.p_mpt_id')
            ->join('master_categories', 'master_categories.mc_id', '=', 'products.p_mc_id')
            ->join('master_sub_categories', 'master_sub_categories.msc_id', '=', 'products.p_msc_id')
            ->leftjoin('master_packing_types', 'master_packing_types.mpact_id', '=', 'products.p_mpact_id')
            ->where('products.p_id', $P_ID)
            ->select('*')
            ->first();

        return $data;
    }

    public function get_product_level($P_ID)
    {
        $data = DB::table('product_level')
            ->join('master_levels', 'master_levels.ml_id', '=', 'product_level.pl_ml_id')
            ->where('product_level.pl_status', 1)
            ->where('product_level.pl_p_id', $P_ID)
            ->select('*')
            ->get();

        return $data;
    }

    public function get_product_tags($P_ID)
    {
        $data = DB::table('product_tags')
            ->join('master_tags', 'master_tags.mt_id', '=', 'product_tags.pt_mt_id')
            ->where('product_tags.pt_status', 1)
            ->where('product_tags.pt_p_id', $P_ID)
            ->select('*')
            ->get();

        return $data;
    }

    public function get_filtered_product_details($FROM_DATE, $TO_DATE, $P_ID)
    {
        $formattedFromDate = date('Y-m-d', strtotime($FROM_DATE));
        $formattedToDate = date('Y-m-d', strtotime($TO_DATE . ' +1 days'));

        $query = DB::table('products as p')
            ->select(
                'p.*',
                'o.o_business_name',
                'mm.mpt_name',
                'mc.mc_name',
                'msc.msc_name',
                'mbf.mpact_name',
                DB::raw("GROUP_CONCAT(DISTINCT mg.ml_name ORDER BY mg.ml_name SEPARATOR ', ') as levels"),
                DB::raw("GROUP_CONCAT(DISTINCT ms.mt_name ORDER BY ms.mt_name SEPARATOR ', ') as tags"),
                'in_user.su_name as inserted_by',
                'up_user.su_name as updated_by'
            )
            ->join('master_product_types as mm', 'mm.mpt_id', '=', 'p.p_mpt_id')
            ->join('master_categories as mc', 'mc.mc_id', '=', 'p.p_mc_id')
            ->join('master_sub_categories as msc', 'msc.msc_id', '=', 'p.p_msc_id')
            ->leftJoin('master_packing_types as mbf', 'mbf.mpact_id', '=', 'p.p_mpact_id')
            ->join('organizations as o', 'o.o_id', '=', 'p.p_supplier_id')
            ->leftJoin('product_level as pg', function ($join) {
                $join->on('pg.pl_p_id', '=', 'p.p_id')
                    ->where('pg.pl_status', 1);
            })
            ->leftJoin('master_levels as mg', 'mg.ml_id', '=', 'pg.pl_ml_id')
            ->leftJoin('product_tags as ps', function ($join) {
                $join->on('ps.pt_p_id', '=', 'p.p_id')
                    ->where('ps.pt_status', 1);
            })
            ->leftJoin('master_tags as ms', 'ms.mt_id', '=', 'ps.pt_mt_id')


            ->leftJoin('system_users as in_user', 'in_user.su_id', '=', 'p.p_inserted_by')
            ->leftJoin('system_users as up_user', 'up_user.su_id', '=', 'p.p_updated_by')

            ->where('p.p_status', 1);

        if (empty($P_ID)) {
            $query->whereBetween('p.p_inserted_date', [$formattedFromDate, $formattedToDate]);
        } else {
            $query->where('p.p_id', $P_ID);
        }

        $data =  $query->orderByDesc('p.p_inserted_date')->groupBy('p.p_id')->get();

        return $data;
    }

    public function get_filtered_in_list_products($FROM_DATE, $TO_DATE, $PRODUCT_ID)
    {
        $formattedFromDate = date('Y-m-d', strtotime($FROM_DATE));
        $formattedToDate = date('Y-m-d', strtotime($TO_DATE . ' +1 days'));

        $result = DB::table('stock_in_list')
            ->join('stock', function ($join) {
                $join->on('stock.s_sil_id', '=', 'stock_in_list.sil_id')
                    ->where('stock.s_status', 1);
            })
            ->join('master_warehouses', 'master_warehouses.mw_id', '=', 'stock_in_list.sil_mw_id')
            ->join('products', 'products.p_id', '=', 'stock.s_p_id')
            ->join('system_users', 'system_users.su_id', '=', 'stock.s_inserted_by')
            ->where('products.p_id', $PRODUCT_ID)
            ->whereBetween('stock.s_inserted_date', [$formattedFromDate, $formattedToDate])
            ->select('*')
            ->orderByDesc('stock_in_list.sil_inserted_date')
            ->get();

        return  $result;
    }

    public function get_filtered_out_list_products($FROM_DATE, $TO_DATE, $PRODUCT_ID)
    {
        $formattedFromDate = date('Y-m-d', strtotime($FROM_DATE));
        $formattedToDate = date('Y-m-d', strtotime($TO_DATE . ' +1 days'));

        $result = DB::table('stock_out_list')
            ->join('stock', function ($join) {
                $join->on('stock.s_sol_id', '=', 'stock_out_list.sol_id')
                    ->where('stock.s_status', 1);
            })
            ->join('master_warehouses', 'master_warehouses.mw_id', '=', 'stock_out_list.sol_mw_id')
            ->join('products', 'products.p_id', '=', 'stock.s_p_id')
            ->join('system_users', 'system_users.su_id', '=', 'stock.s_inserted_by')
            ->where('products.p_id', $PRODUCT_ID)
            ->whereBetween('stock.s_inserted_date', [$formattedFromDate, $formattedToDate])
            ->select('*')
            ->orderByDesc('stock_out_list.sol_inserted_date')
            ->get();

        return  $result;
    }

    public function get_product_in_list_count($PRODUCT_ID, $DATE)
    {
        $count = DB::table('stock_in_list')
            ->join('stock', function ($join) {
                $join->on('stock.s_sil_id', '=', 'stock_in_list.sil_id')
                    ->where('stock.s_status', 1);
            })
            ->join('master_warehouses', 'master_warehouses.mw_id', '=', 'stock_in_list.sil_mw_id')
            ->join('products', 'products.p_id', '=', 'stock.s_p_id')
            ->join('system_users', 'system_users.su_id', '=', 'stock.s_inserted_by')
            ->where('products.p_id', $PRODUCT_ID)
            ->where('stock.s_inserted_date', 'LIKE', $DATE . '%')
            ->select('*')
            ->count();

        return  $count;
    }

    public function get_product_out_list_count($PRODUCT_ID, $DATE)
    {
        $count = DB::table('stock_out_list')
            ->join('stock', function ($join) {
                $join->on('stock.s_sol_id', '=', 'stock_out_list.sol_id')
                    ->where('stock.s_status', 1);
            })
            ->join('master_warehouses', 'master_warehouses.mw_id', '=', 'stock_out_list.sol_mw_id')
            ->join('products', 'products.p_id', '=', 'stock.s_p_id')
            ->join('system_users', 'system_users.su_id', '=', 'stock.s_inserted_by')
            ->where('products.p_id', $PRODUCT_ID)
            ->where('stock.s_inserted_date', 'LIKE', $DATE . '%')
            ->select('*')
            ->count();

        return  $count;
    }

    public function get_product_available_count($PRODUCT_ID)
    {
        $data = DB::table('available_stock')
            ->select(DB::raw('SUM(available_stock.as_available_qty) as as_available_qty'))
            ->where('available_stock.as_status', 1)
            ->where('available_stock.as_p_id', $PRODUCT_ID)
            ->groupBy('available_stock.as_p_id')
            ->first();

        return  $data;
    }

    public function get_filtered_available_stock_products($MW_ID, $PRODUCT_ID)
    {
        $query = DB::table('available_stock')
            ->join('products', 'products.p_id', '=', 'available_stock.as_p_id')
            ->join('master_warehouses', 'master_warehouses.mw_id', '=', 'available_stock.as_mw_id')
            ->join('organizations', 'organizations.o_id', '=', 'products.p_supplier_id')
            ->join('master_product_types', 'master_product_types.mpt_id', '=', 'products.p_mpt_id')
            ->join('master_categories', 'master_categories.mc_id', '=', 'products.p_mc_id')
            ->join('master_sub_categories', 'master_sub_categories.msc_id', '=', 'products.p_msc_id')
            ->where('available_stock.as_status', 1)
            ->where('available_stock.as_p_id', $PRODUCT_ID)
            ->where('available_stock.as_available_qty', '>', 0)
            ->select(
                'available_stock.*',
                'products.*',
                'master_warehouses.*',
                'organizations.*',
                'master_product_types.*',
                'master_categories.*',
                'master_sub_categories.*',
                DB::raw("(SELECT GROUP_CONCAT(DISTINCT master_levels.ml_name ORDER BY master_levels.ml_name SEPARATOR ', ')
            FROM product_level
            JOIN master_levels ON master_levels.ml_id = product_level.pl_ml_id
            WHERE product_level.pl_p_id = products.p_id
            AND product_level.pl_status = 1) AS levels"),
                DB::raw("(SELECT GROUP_CONCAT(DISTINCT master_tags.mt_name ORDER BY master_tags.mt_name SEPARATOR ', ')
            FROM product_tags
            JOIN master_tags ON master_tags.mt_id = product_tags.pt_mt_id
            WHERE product_tags.pt_p_id = products.p_id
            AND product_tags.pt_status = 1) AS tags")
            );

        if ($MW_ID != 'ALL') {
            $query->where('master_warehouses.mw_id', $MW_ID);
        }
        $result =  $query->get();

        return $result;
    }
}
