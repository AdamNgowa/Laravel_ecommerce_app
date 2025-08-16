<!DOCTYPE html>
<html>
  @include('admin.css')
  <head>
    <style type="text/css">
        input[type="text"], input[type="number"], select, textarea {
            color: black;
            width: 400px;
            height: 30px;
            border-radius: 5px;
            padding-left: 10px;
        }
        .div_deg {
            justify-content: center;
            align-items: center;
            display: flex;
            padding: 20px;
        }
        textarea {
            width: 400px;
            height: 100px;
        }
        
        h1{
            color:white;
        }

        label {
            display: inline-block;
            width: 150px;
            font-size: 16px!important;
            color: white!important;
        }
    </style>
  </head>
  <body>
    @include('admin.header')
    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
      @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="page-header">

        <h1>Add Product</h1>
          
        <!-- input form -->
        <div class="div_deg">
            <form action="{{url('upload_product')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div>
                    <label >Product Title</label>
                    <input type="text" name="title" placeholder="Write a title" required>
                </div>
                <div>
                    <label >Description</label>
                   <textarea name="description" placeholder="Write a description" required></textarea>
                </div>
                <div>
                    <label >Price</label>
                    <input type="text" name="price" required>
                </div>
                <div>
                    <label >Quantity</label>
                    <input type="number" name="qty" required>
                </div>

                <div>

                    <label >Product Category</label>

                    <select name="category" required>

                        <option >Select an option</option>

                        @foreach($category as $category)
                        <option value="{{$category->category_name}}">{{$category->category_name}}</option>
                        @endforeach
                    </select>
                    
                </div>
                <div>
                    <label > Product Image</label>
                    <input type="file" name="image" required>
                </div>
                <div style="padding-top: 30px">                   
                    <input type="submit" class="btn btn-success" value="Add Product">
                </div>
            </form>
        </div>


      </div>
    </div>
    <!-- JavaScript files-->
    <script src="{{asset('admincss/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('admincss/vendor/popper.js/umd/popper.min.js')}}"> </script>
    <script src="{{asset('admincss/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('admincss/vendor/jquery.cookie/jquery.cookie.js')}}"> </script>
    <script src="{{asset('admincss/vendor/chart.js/Chart.min.js')}}"></script>
    <script src="{{asset('admincss/vendor/jquery-validation/jquery.validate.min.js')}}"></script>
    <script src="{{asset('admincss/js/front.js')}}"></script>
    <script src="{{asset('admincss/js/charts-home.js')}}"></script>
  </body>
</html>