<!DOCTYPE html>
<html>
  @include('admin.css')

  <head>
    <style type="text/css">
        .div_deg {
            justify-content: center;
            align-items: center;
            display: flex;
            padding: 20px;
        }

        input[type="text"] {
            color: black;
            width: 400px;
            height: 30px;
            border-radius: 5px;
            padding-left: 10px;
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

            <h1 style="color:white">Update Category</h1>

            <div class="div_deg">
                <!-- Form to update category -->
                <form action="{{url('update_category', $data->id)}}" method="post">
                    @csrf
                    <!-- CSRF token for security -->
                    <input type="text" name="category" value="{{$data->category_name}}" >
                    <input type="submit" class="btn btn-primary" value="Update Category">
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