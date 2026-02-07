    <link href="{{url('/')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="{{url('/')}}/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />

    <form id="EDIT_PRODUCT_FORM" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="P_ID" id="P_ID" value="{{$PRODUCT_DETAILS->p_id}}">

        <div class="row">
            <div class="col-xl-12">
                <div class="section-title-wrapper">
                    <div class="section-line"></div>
                    <div class="section-title">BASIC INFORMATION</div>
                    <div class="section-line"></div>
                </div>
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">PRODUCT NAME</label>
                <input type="text" name="NAME" id="NAME" class="form-control" value="{{$PRODUCT_DETAILS->p_name}}">
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">SKU</label>
                <input type="text" name="ISBN" id="ISBN" class="form-control" value="{{$PRODUCT_DETAILS->p_isbn}}">
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">BRAND</label>
                <input type="text" name="BRAND" id="BRAND" class="form-control" value="{{$PRODUCT_DETAILS->p_brand}}">
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">SUPPLIER_ID</label>
                <select name="SUPPLIER_ID" id="SUPPLIER_ID" class="form-control select2" width="100%">
                    @foreach($SUPPLIERS as $SUPPLIER)
                    @if($PRODUCT_DETAILS->p_supplier_id == $SUPPLIER->o_id)
                    <option value="{{$SUPPLIER->o_id}}" selected>{{$SUPPLIER->o_business_name}} ({{$SUPPLIER->o_name}})</option>
                    @else
                    <option value="{{$SUPPLIER->o_id}}">{{$SUPPLIER->o_business_name}} ({{$SUPPLIER->o_name}})</option>
                    @endif
                    @endforeach
                </select>
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">PRODUCT TYPE</label>
                <select name="MPT_ID" id="MPT_ID" class="form-control select2" width="100%">
                    @foreach($PRODUCT_TYPES as $PRODUCT_TYPE)
                    @if($PRODUCT_DETAILS->p_mpt_id == $PRODUCT_TYPE->mpt_id)
                    <option value="{{$PRODUCT_TYPE->mpt_id}}" selected>{{$PRODUCT_TYPE->mpt_name}}</option>
                    @else
                    <option value="{{$PRODUCT_TYPE->mpt_id}}">{{$PRODUCT_TYPE->mpt_name}}</option>
                    @endif
                    @endforeach
                </select>
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">LEVELS</label>
                <div id="selectLevels">
                    <select class="select2 form-select select2-multiple" multiple="multiple" id="ML_ID" data-placeholder="Choose ..." style="width:100%" name="ML_ID[]">
                        @foreach($LEVELS as $DATA)
                        @if (in_array($DATA->ml_id, $PRODUCT_LEVELS_IDS))
                        <option value="{{ $DATA->ml_id }}" selected>{{ $DATA->ml_name }}</option>
                        @else
                        <option value="{{ $DATA->ml_id }}">{{ $DATA->ml_name }}</option>
                        @endif
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">TAGS</label>
                <div id="selectTags">
                    <select class="select2 form-select select2-multiple" multiple="multiple" id="MS_ID" data-placeholder="Choose ..." style="width:100%" name="MS_ID[]">
                        @foreach($TAGS as $DATA)
                        @if (in_array($DATA->mt_id, $PRODUCT_TAGS_IDS))
                        <option value="{{ $DATA->mt_id }}" selected>{{ $DATA->mt_name }}</option>
                        @else
                        <option value="{{ $DATA->mt_id }}">{{ $DATA->mt_name }}</option>
                        @endif
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">CATEGORY</label>
                <select name="MC_ID" id="MC_ID" class="form-control select2" width="100%">
                    @foreach($CATEGORIES as $CATEGORY)
                    @if($PRODUCT_DETAILS->p_mc_id == $CATEGORY->mc_id)
                    <option value="{{$CATEGORY->mc_id}}" selected>{{$CATEGORY->mc_name}}</option>
                    @else
                    <option value="{{$CATEGORY->mc_id}}">{{$CATEGORY->mc_name}}</option>
                    @endif
                    @endforeach
                </select>
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">SUB CATEGORY</label>
                <select class="js-example-basic-single form-control" data-placeholder="Choose ..." style="width:100%" name="MSC_ID" id="MSC_ID">
                    @if($PRODUCT_DETAILS->p_msc_id)
                    <option value="{{ $PRODUCT_DETAILS->p_msc_id }}" selected>
                        {{ $PRODUCT_DETAILS->msc_name  }}
                    </option>
                    @endif
                </select>
            </div>
            <div class="col-lg-6 mt-2">
                <label for="">STATUS <span class="text-danger">*</span></label>
                <select name="ACTIVE_STATUS" id="ACTIVE_STATUS" class="form-select" required>
                    @if($PRODUCT_DETAILS->p_is_active == 1)
                    <option value="ACTIVE" selected>ACTIVE</option>
                    <option value="INACTIVE">INACTIVE</option>
                    @else
                    <option value="ACTIVE">ACTIVE</option>
                    <option value="INACTIVE" selected>INACTIVE</option>
                    @endif
                </select>
            </div>
            <div class="col-xl-12 mt-2">
                <label for="">DESCRIPTION</label>
                <textarea name="DESCRIPTION" id="DESCRIPTION" class="form-control" rows="4">{{$PRODUCT_DETAILS->p_description}}</textarea>
            </div>

            <div class="col-xl-12 mt-4">
                <div class="section-title-wrapper">
                    <div class="section-line"></div>
                    <div class="section-title">ADDITIONAL INFORMATION</div>
                    <div class="section-line"></div>
                </div>
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">MODEL</label>
                <input type="text" name="MODEL" id="MODEL" class="form-control" value="{{$PRODUCT_DETAILS->p_model}}">
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">MANUFACTURE YEAR</label>
                <select name="MANUFACTURE_YEAR" id="MANUFACTURE_YEAR" class="form-select">
                    <option value="">Select Year</option>
                    <?php for ($y = date("Y"); $y >= 1900; $y--) : ?>
                        @if($PRODUCT_DETAILS->p_manufacture_year == $y)
                        <option value="<?= $y ?>" selected><?= $y ?></option>
                        @else
                        <option value="<?= $y ?>"><?= $y ?></option>
                        @endif
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">UNIT SIZE / WEIGHT</label>
                <input type="number" name="WEIGHT" id="WEIGHT" class="form-control" value="{{$PRODUCT_DETAILS->p_weight}}">
            </div>
            <div class="col-xl-6 mt-2">
                <label for="">PACKING TYPE</label>
                <select name="PACKING_TYPE" id="PACKING_TYPE" class="form-select">
                    @foreach($PACKING_TYPES as $FORMAT)
                    @if($PRODUCT_DETAILS->p_mpact_id == $FORMAT->mpact_id)
                    <option value="{{$FORMAT->mpact_id}}" selected>{{$FORMAT->mpact_name}}</option>
                    @else
                    <option value="{{$FORMAT->mpact_id}}">{{$FORMAT->mpact_name}}</option>
                    @endif
                    @endforeach
                </select>
            </div>

            <div class="col-xl-4 mt-3">
                <div id="EDIT_PRODUCT_FORM_BTN">
                    <button class="btn btn-primary w-100">UPDATE</button>
                </div>
            </div>
        </div>

    </form>

    <script src="{{url('/')}}/assets/libs/select2/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#EDIT_PRODUCT_FORM').on('submit', function(e) {
                e.preventDefault();
                $('#EDIT_PRODUCT_FORM_BTN').html('<button class="btn btn-primary w-100" disabled><i class="bx bx-loader bx-spin font-size-16 align-middle me-2"></i> VERIFYING..</button>');

                e.preventDefault();
                var formData = $(this).serialize();

                $.ajax({
                    url: "{{url('/')}}/update_product",
                    type: "POST",
                    data: formData,
                    dataType: 'json',
                    success: function(data) {

                        if (data.success) {
                            Swal.fire(
                                'Success!',
                                data.success,
                                'success'
                            ).then((result) => {
                                if (result.isConfirmed) {
                                    location.reload();
                                } else {
                                    location.reload();
                                }
                            });
                        }

                        if (data.error) {
                            Swal.fire(
                                'Error!',
                                data.error,
                                'error'
                            );
                            $('#EDIT_PRODUCT_FORM_BTN').html('<button class="btn btn-primary w-100" type="submit">UPDATE</button>');
                        }
                    },
                    error: function(error) {
                        Swal.fire(
                            'Error!',
                            error,
                            'error'
                        );
                        $('#EDIT_PRODUCT_FORM_BTN').html('<button class="btn btn-primary w-100" type="submit">UPDATE</button>');
                    }
                });
            });
        });


        $('#profile_edit_modal').on('shown.bs.modal', function() {
            // re-init select2 for all selects inside this modal
            $(this).find('.select2').select2({
                dropdownParent: $('#profile_edit_modal')
            });
        });

        $('#profile_edit_modal').on('shown.bs.modal', function() {
            let modal = $(this);

            // Small delay ensures AJAX content is in DOM
            setTimeout(function() {
                // Destroy any old select2 (avoids duplicates)
                modal.find('#MSC_ID.select2-hidden-accessible').select2('destroy');

                // Init MSC_ID
                modal.find('#MSC_ID').select2({
                    dropdownParent: modal,
                    placeholder: "Choose...",
                    ajax: {
                        url: function() {
                            return '<?= url('/') ?>/get_sub_categories/' + $('#MC_ID').val();
                        },
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                q: params.term
                            };
                        },
                        processResults: function(data) {
                            return {
                                results: data.map(function(item) {
                                    return {
                                        id: item.msc_id,
                                        text: item.msc_name
                                    };
                                })
                            };
                        },
                        cache: true
                    },
                    minimumInputLength: 1
                });

                // Rebind MC_ID change
                modal.find('#MC_ID').off('change').on('change', function() {
                    modal.find('#MSC_ID').val(null).trigger('change');
                });

            }, 200); // delay to let AJAX inject content
        });
    </script>