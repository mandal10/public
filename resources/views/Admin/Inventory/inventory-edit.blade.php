@extends('layouts.main')
@section('title', 'Inventory Edit')

@section('main-content')

    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('inventory') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Inventory Edit</h1>
                        <form action="{{ route('inventory-update', ['id' => $inventory->slug]) }}" method="POST"
                            enctype="multipart/form-data" id="inventory-update">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Company Name <sup>*</sup></label>
                                        <input type="text" name="company_name" id="company_name" placeholder="Company Name"
                                            value="{{ old('name',isset($inventory->vendor) ? $inventory->vendor->company_name : '' )}}">
                                            @if ($errors->has('company_name'))
                                            <p class="arror_text">{{ $errors->first('company_name') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <input type="hidden" name="slug" id="slug" value="{{isset($inventory) ? $inventory->slug : ''}}">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Item Name <sup>*</sup></label>
                                           <select name="item_id" id="item_id">
                                            <option value="">Please select item</option>
                                            @if(isset($items) && !empty($items))
                                            @foreach($items as $item)
                                            <option value="{{$item->id}}" {{$item->id == (isset($inventory->getItem) ? $inventory->getItem->id : '') ? 'selected' : ''}}>{{$item->name}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        @if ($errors->has('item_id'))
                                        <p class="arror_text">{{ $errors->first('item_id') }}</p>
                                    @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">MF ID <sup>*</sup></label>
                                        <input type="text" name="mfid" id="mfid" placeholder="MF ID"
                                            value="{{ old('mfid', isset($inventory) ? $inventory->mfid : '')}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Article No <sup>*</sup></label>
                                        <input type="text" name="article_no" id="article_no" placeholder="Article No"
                                            value="{{old('article_no',isset($inventory) ? $inventory->article_no : '')}}" readonly>
                                            @if ($errors->has('article_no'))
                                            <p class="arror_text">{{ $errors->first('article_no') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Quantity (meters) <sup>*</sup></label>
                                        <input type="text" name="qty" id="qty" placeholder="Quantity meters"
                                            value="{{old('qty',isset($inventory) ? $inventory->qty : '' )}}" oninput="makeTotalValue(this)">
                                            @if ($errors->has('qty'))
                                            <p class="arror_text">{{ $errors->first('qty') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Min Level <sup>*</sup></label>
                                        <input type="text" name="alert_level" id="alert_level" placeholder="Min Level"
                                            value="{{old('alert_level',isset($inventory) ? $inventory->alert_level : '')}}">
                                            @if ($errors->has('alert_level'))
                                            <p class="arror_text">{{ $errors->first('alert_level') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Buying Price <sup>*</sup></label>
                                        <input type="text" name="buying_price" id="buying_price" placeholder="Buying Price"
                                            value="{{ old('buying_price',isset($inventory) ? $inventory->buying_price : '')}}">
                                            @if ($errors->has('buying_price'))
                                            <p class="arror_text">{{ $errors->first('buying_price') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Selling Price <sup>*</sup></label>
                                        <input type="text" name="selling_price" id="selling_price" placeholder="Selling Price"
                                            value="{{ old('selling_price',isset($inventory) ? $inventory->selling_price : '' )}}" oninput="makeTotalValue(this)">
                                            @if ($errors->has('selling_price'))
                                            <p class="arror_text">{{ $errors->first('selling_price') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Margin ( By Times) <sup>*</sup></label>
                                        <input type="text" name="margin_by_time" id="margin_by_time" placeholder="Margin By Times"
                                            value="{{ old('margin_by_time',isset($inventory) ? $inventory->margin_by_time : '' )}}">
                                            @if ($errors->has('margin_by_time'))
                                            <p class="arror_text">{{ $errors->first('margin_by_time') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Margin ( By Amount ) <sup>*</sup></label>
                                        <input type="text" name="margin_by_amount" id="margin_by_amount"
                                            placeholder="Margin By Amount"
                                            value="{{ old('margin_by_amount', isset($inventory) ? $inventory->margin_by_amount : '')}}">
                                            @if ($errors->has('margin_by_amount'))
                                            <p class="arror_text">{{ $errors->first('margin_by_amount') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Block No. <sup>*</sup></label>
                                        <input type="text" name="block_no" id="block_no" placeholder="Block No."
                                            value="{{ old('block_no',isset($inventory) ? $inventory->block_no : '')}}">
                                            @if ($errors->has('block_no'))
                                            <p class="arror_text">{{ $errors->first('block_no') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Value (on selling price) <sup>*</sup></label>
                                        <input type="text" name="totalValue" id="totalValue"
                                            placeholder="Total Value"
                                            value="{{ old('totalValue', isset($inventory) ? $inventory->qty * $inventory->selling_price : '' )}}" readonly>
                                            @if ($errors->has('totalValue'))
                                            <p class="arror_text">{{ $errors->first('totalValue') }}</p>
                                           @endif
                                    </div>
                                </div>
                                    <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Upload Images (Max file size : 1MB)<sup>*</sup></label>
                                        <label class="upload-label" for="single-file">
                                            <img class="upload-label-icon"
                                                src="{{ url('/assets/images/select-icon.svg') }}" alt="Profile Image">
                                            <div class="select_img_pro">
                                                <h4>Select Images</h4>
                                            </div>
                                        </label>
                                        <input class="upload-input" id="single-file" name="image[]" type="file" aria-hidden="null"
                                                aria-label="enviar arquivo" onchange="showFileName(this)" multiple hidden/>
                                            <div class="upload-list"></div>
                                            <div id="file-name"></div>
                                            @if ($errors->has('image'))
                                            <p class="arror_text">{{ $errors->first('image') }}</p>
                                           @endif
                                           @error('image.*')
                                           <div class="arror_text">{{ $message }}</div>
                                           @enderror
                                        <div class="upload_img_show">
                                        @if (isset($inventory->images) && !empty($inventory->images))
                                            @foreach(json_decode($inventory->images, true) as $item)
                                            <div class="edit_image">
                                                        <div class="edit_image">
                                                            <img class="select_image" src="{{App\Services\UploadImage::getExistsSignedUrl($item)}}" alt="Images" data-index="{{ $loop->iteration - 1 }}">
                                                        </div>
                                                <div class="cancel_icon">
                                                    <img class="cancle_select_img"
                                                        src="{{ url('/assets/images/cancel.png') }}" alt="cancle-profile" onclick="deleteImage({{ $loop->iteration - 1}})"
                                                        data-index="{{ $loop->iteration - 1 }}" >
                                                </div>
                                            </div>
                                            @endforeach
                                            @else
                                                No Images
                                            @endif
                                        </div>
                                      
                                    </div>
                                </div>
                                <input type="hidden" id="deletedIndexes" name="deletedIndexes" value="[]">

                                    <div class="col-lg-8 col-md-12 col-sm-12 right_btn_box">
                                       
                                        <button class="save_btn FormSubmitBtn" type="submit" id="submitBtn">Save
                                            <div class="spinner-border" id="loader" style="display: none;" role="status">
                                                <span class="sr-only">Loading...</span>
                                              </div>
                                        </button>
                                    </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        function makeTotalValue(that)
        {
           let totalValue =  that.name == "qty" ? that.value * (document.getElementById('selling_price').value) : that.value * (document.getElementById('qty').value);
           document.getElementById('totalValue').value = totalValue;
        }

    </script>
    <script>
        $(function() {
            $('#inventory-update').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
    </script>
<script>
        /*
           helps to get deleted index of files
        */
        function deleteImage(index) {
            Swal.fire({
            title: 'Confirmation',
            text: 'Are you sure you want to remove this image?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No'
                }).then((result) => {
                if (result.isConfirmed) {
                    
                    // #just to hide the images
                var slug =  document.getElementById('slug').value
                var image = document.querySelectorAll(`img[data-index="${index}"]`);

                for(let i=0;i<image.length;i++)
                {
                    image[i].style.display = "none";
                }
                var deletedIndexes = JSON.parse(document.getElementById('deletedIndexes').value);
                if (!deletedIndexes.includes(index)) {
                    deletedIndexes.push(index);
                }
                document.getElementById('deletedIndexes').value = JSON.stringify(deletedIndexes);
           $.ajax({
               url: "{{ route('delete-inventory-image') }}",
               method: "get",
               dataType: "json",
               data: {
                   "_token":  "{{ csrf_token() }}",
                   "deletedIndexes":deletedIndexes ,
                   "slug"   : slug
               },
               success: function(response) {
                if(response.status)
                {
                    toastr.options = {
                        "timeOut": "1000" 
                    };
                    toastr.success(response.success);
                }else{
                    toastr.error(response.error || "Something went wrong");
                }
               },
               error: function(xhr, request, status, errorsponse) {
                   toastr.error(xhr.responseText);
               }
           }); 
            }
        });   
        }
          /*
           helps to show file name
        */
           function showFileName(that){
            let filename = [];
            let length = that.files.length;
            for(let i = 0;i<length; i++)
            {
                filename.push(that.files[i].name);
            }
            $("#file-name").text(filename.join(", "));
        }
</script>
@endsection
