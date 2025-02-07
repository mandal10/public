@extends('layouts.main')
@section('title', 'Inventory Edit')

@section('main-content')
<style>
    html * {
  box-sizing: border-box;
}

p {
  margin: 0;
}

.upload {
  &__box {
    padding: 40px;
  }
  &__inputfile {
    width: .1px;
    height: .1px;
    opacity: 0;
    overflow: hidden;
    position: absolute;
    z-index: -1;
  }
  
  &__btn {
    display: inline-block;
    font-weight: 600;
    color: #fff;
    text-align: center;
    min-width: 116px;
    padding: 5px;
    transition: all .3s ease;
    cursor: pointer;
    border: 2px solid;
    background-color: #4045ba;
    border-color: #4045ba;
    border-radius: 10px;
    line-height: 26px;
    font-size: 14px;
    
    &:hover {
      background-color: unset;
      color: #4045ba;
      transition: all .3s ease;
    }
    
    &-box {
      margin-bottom: 10px;
    }
  }
  
  &__img {
    &-wrap {
      display: flex;
      flex-wrap: wrap;
      margin: 0 -10px;
    }
    
    &-box {
      width: 200px;
      padding: 0 10px;
      margin-bottom: 12px;
    }
    
    &-close {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background-color: rgba(0, 0, 0, 0.5);
        position: absolute;
        top: 10px;
        right: 10px;
        text-align: center;
        line-height: 24px;
        z-index: 1;
        cursor: pointer;

        &:after {
          content: '\2716';
          font-size: 14px;
          color: white;
        }
      }
  }
}

.img-bg {
  background-repeat: no-repeat;
  background-position: center;
  background-size: cover;
  position: relative;
  padding-bottom: 100%;
}
</style>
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
                                        <input type="text" class="disabled_input" name="company_name" id="company_name" placeholder="Company Name"
                                            value="{{ old('name',isset($inventory->vendor) ? $inventory->vendor->company_name : '' )}}" readonly>
                                            @if ($errors->has('company_name'))
                                            <p class="arror_text">{{ $errors->first('company_name') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box" class="disabled_input">
                                        <label for="">Bill<sup>*</sup></label>
                                        <input type="text" class="disabled_input" name="bill_no" id="bill_no" placeholder="Bill No"
                                        value="{{isset($stocks) ? $stocks->bill_no : ''}}" readonly>
                                        {{-- <select name="bill_no" id="bill_no" onchange="getInventoryData(this)">
                                         <option value="">Please select bill</option>
                                         @if(isset($stocks) && !empty($stocks))
                                         <option value="{{$stocks->bill_no}}">{{$stocks->bill_no}}</option>
                                         @endif
                                     </select> --}}
                                     @if ($errors->has('bill_no'))
                                     <p class="arror_text">{{ $errors->first('bill_no') }}</p>
                                 @endif
                                    </div>
                                </div>
                                <input type="hidden" name="slug" id="slug" value="{{isset($inventory) ? $inventory->slug : ''}}">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Item Name <sup>*</sup></label>
                                           <select name="item_id" id="item_id" >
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
                                        <input type="text" class="disabled_input" name="mfid" id="mfid" placeholder="MF ID"
                                            value="{{ old('mfid', isset($inventory) ? $inventory->mfid : '')}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Article No <sup>*</sup></label>
                                        <input type="text" name="article_no" class="disabled_input" id="article_no" placeholder="Article No"
                                            value="{{old('article_no',isset($inventory) ? $inventory->article_no : '')}}" readonly>
                                            @if ($errors->has('article_no'))
                                            <p class="arror_text">{{ $errors->first('article_no') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Quantity (meters) <sup>*</sup></label>
                                        <input type="text" value="{{old('qty',isset($inventoryStock) ? $inventoryStock->qty : '' )}}" name="qty" id="qty" placeholder="Quantity meters"
                                             oninput="makeTotalValue(this)">
                                            @if ($errors->has('qty'))
                                            <p class="arror_text">{{ $errors->first('qty') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Min Level <sup>*</sup></label>
                                        <input  name="alert_level" id="alert_level" placeholder="Min Level" type="number" min="0" oninput="validity.valid||(value='');"
                                            value="{{old('alert_level',isset($inventoryStock) ? $inventoryStock->alert_level : '')}}">
                                            @if ($errors->has('alert_level'))
                                            <p class="arror_text">{{ $errors->first('alert_level') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Buying Price <sup>*</sup></label>
                                        @if(isset($billCount) && $billCount > 1)
                                        <input type="number" class="disabled_input" min="0" oninput="makeValuesToAppend(this)" name="buying_price" id="buying_price" placeholder="Buying Price"
                                            value="{{ old('buying_price',isset($inventoryStock) ? $inventoryStock->buying_price : '')}}" readonly>
                                            @else
                                            <input type="number" min="0" oninput="makeValuesToAppend(this)" name="buying_price" id="buying_price" placeholder="Buying Price"
                                            value="{{ old('buying_price',isset($inventoryStock) ? $inventoryStock->buying_price : '')}}">
                                            @endif
                                            @if ($errors->has('buying_price'))
                                            <p class="arror_text">{{ $errors->first('buying_price') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Selling Price <sup>*</sup></label>
                                        <input type="number" min="0"   name="selling_price" id="selling_price" placeholder="Selling Price"
                                            value="{{ old('selling_price',isset($inventoryStock) ? $inventoryStock->selling_price : '' )}}" oninput="makeTotalValue(this)">
                                            @if ($errors->has('selling_price'))
                                            <p class="arror_text">{{ $errors->first('selling_price') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Margin ( By Times) <sup>*</sup></label>
                                        <input type="number" min="0" oninput="validity.valid||(value='');" class="disabled_input" name="margin_by_time" id="margin_by_time" placeholder="Margin By Times"
                                            value="{{ old('margin_by_time',isset($inventory) ? $inventory->margin_by_time : '' )}}" readonly>
                                            @if ($errors->has('margin_by_time'))
                                            <p class="arror_text">{{ $errors->first('margin_by_time') }}</p>
                                           @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Margin ( By Amount ) <sup>*</sup></label>
                                        <input type="number" min="0" oninput="validity.valid||(value='');" class="disabled_input" name="margin_by_amount" id="margin_by_amount"
                                            placeholder="Margin By Amount"
                                            value="{{ old('margin_by_amount', isset($inventory) ? $inventory->margin_by_amount : '')}}" readonly>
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
                                        {{-- <label class="upload-label" for="single-file">
                                            <img class="upload-label-icon"
                                                src="{{ url('/assets/images/select-icon.svg') }}" alt="Profile Image">
                                            <div class="select_img_pro">
                                                <h4>Select Images</h4>
                                            </div>
                                        </label> --}}
                                        {{-- <input class="upload-input" id="single-file" name="image[]" type="file" aria-hidden="null"
                                                aria-label="enviar arquivo" onchange="showFileName(this)" multiple hidden/>
                                            <div class="upload-list"></div>
                                            <div id="file-name"></div> --}}

                                            <div class="upload__box">
                                                <div class="upload__btn-box edit_image">
                                                  <label class="upload__btn">
                                                        <input type="file" multiple="" id="name" name="image[]" data-max_length="20" class="upload__inputfile">
                                                  </label>
                                                </div>
                                                <div class="upload_img_show"></div>
                                              </div>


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

                                    <div class="col-lg-12 col-md-12 col-sm-12 right_btn_box">
                                       
                                        <button class="save_btn FormSubmitBtn" type="submit" id="submitBtn">Update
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
        function getInventoryData(that)
        {
            $.ajax({
               url: "{{ route('inventory-bill-data') }}",
               method: "get",
               dataType: "json",
               data: {
                   "_token":  "{{ csrf_token() }}",
                   "bill_no": that.value,
               },
               success: function(response) {
                    if(response.status)
                    {
                        let data = response.inventoryStock;
                        $("#alert_level").val(data.alert_level);
                        $("#selling_price").val(data.selling_price);
                        $("#buying_price").val(data.buying_price);
                        $("#qty").val(data.qty);
                        $("#margin_by_amount").val(data.margin_by_amount);
                        $("#margin_by_time").val(data.margin_by_time);
                    }else{
                        toastr.error("Bill Not Found");
                    }
               },
               error: function(xhr, request, status, errorsponse) {
                   toastr.error(xhr.responseText);
               }
           });
        }
    </script>
    <script>
        function makeTotalValue(that)
        {
            if (!that.validity.valid) {
                that.value = '';
            }
            let bPrice = $("#buying_price").val();
            let sPrice = that.name == "qty" ? $("#selling_price").val() : $("#selling_price").val();
            let mByTime = parseFloat(sPrice/bPrice).toFixed(2)
            let mByAmount = parseFloat(sPrice - bPrice).toFixed(2);
            $("#margin_by_time").val(mByTime);
            $("#margin_by_amount").val(mByAmount);
           let totalValue =  that.name == "qty" ? that.value * (document.getElementById('selling_price').value) : that.value * (document.getElementById('qty').value);
           document.getElementById('totalValue').value = totalValue;
        }
        function makeValuesToAppend(that)
        {
            if (!that.validity.valid) {
                that.value = '';
            }
            let sPrice = $("#selling_price").val();
            let bPrice = that.value;
            let qty    = $("#qty").val();
            let mByTime = parseFloat(sPrice/bPrice).toFixed(2)
            let mByAmount = parseFloat(sPrice - bPrice).toFixed(2);
            $("#margin_by_time").val(mByTime);
            $("#margin_by_amount").val(mByAmount);
           let totalValue =  sPrice * qty;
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

<script>
    jQuery(document).ready(function () {
  ImgUpload();
});

function ImgUpload() {
  var imgWrap = "";
  var imgArray = [];

  $('.upload__inputfile').each(function () {
    $(this).on('change', function (e) {
      imgWrap = $(this).closest('.upload__box').find('.upload_img_show');
      var maxLength = $(this).attr('data-max_length');

      var files = e.target.files;
      var filesArr = Array.prototype.slice.call(files);
      var iterator = 0;
      filesArr.forEach(function (f, index) {
        if (!f.type.match('image.*')) {
          return;
        }

        if (imgArray.length > maxLength) {
          return false
        } else {
          var len = 0;
          for (var i = 0; i < imgArray.length; i++) {
            if (imgArray[i] !== undefined) {
              len++;
            }
          }
          if (len > maxLength) {
            return false;
          } 
          else {
            imgArray.push(f);

            var reader = new FileReader();
            reader.onload = function (e) {
              var html = "<div class='edit_image'><div style='background-image: url(" + e.target.result + ")' data-number='" + $(".upload__img-close").length + "' data-file='" + f.name + "' class='select_image'><div class='upload__img-close'><img class='cancle_select_img' src='{{asset('/assets/images/cancel.png') }}'</div></div></div>";
              imgWrap.append(html);
              iterator++;
            }
            reader.readAsDataURL(f);
          }
        }
      });
    });
  });

  $('body').on('click', ".upload__img-close", function (e) {
    var file = $(this).parent().data("file");
    for (var i = 0; i < imgArray.length; i++) {
      if (imgArray[i].name === file) {
        imgArray.splice(i, 1);
        break;
      }
    }
    $(this).parent().parent().remove();
  });
}
</script>
@endsection
