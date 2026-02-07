    <table border="1">
        <thead>
            <tr>
                <th>PRODUCT CODE</th>
                <th>CREATED DATE</th>
                <th>UPDATED DATE</th>
                <th>NAME</th>
                <th>SKU</th>
                <th>BRAND</th>
                <th>SUPPLIER</th>
                <th>PRODUCT TYPE</th>
                <th>LEVELS</th>
                <th>TAGS</th>
                <th>CATEGORY</th>
                <th>SUB CATEGORY</th>
                <th>MODEL</th>
                <th>MANUFACTURE YEAR</th>
                <th>UNIT SIZE / WEIGHT</th>
                <th>PACKING TYPE</th>
                <th>DESCRIPTION</th>
                <th>STATUS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($result as $data)
            <tr>
                <td>{{str_pad($data->p_id, 5, '0', STR_PAD_LEFT)}}</td>
                <td>{{$data->p_inserted_date}}</td>
                <td>{{$data->p_updated_date}}</td>
                <td>{{$data->p_name}}</td>
                <td>{{$data->p_isbn}}</td>
                <td>{{$data->p_brand}}</td>
                <td>{{$data->o_business_name}}</td>
                <td>{{$data->mpt_name}}</td>
                <td>{{$data->levels}}</td>
                <td>{{$data->tags}}</td>
                <td>{{$data->mc_name}}</td>
                <td>{{$data->msc_name}}</td>
                <td>{{$data->p_model}}</td>
                <td>{{$data->p_manufacture_year}}</td>
                <td>{{$data->p_weight}}</td>
                <td>{{$data->mpact_name}}</td>
                <td>{{$data->p_description}}</td>
                <td>{{$data->p_is_active == 1 ? 'ACTIVE':'INACTIVE'}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>