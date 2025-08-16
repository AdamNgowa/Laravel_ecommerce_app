<!DOCTYPE html>
<html>
    <head>
    @include('admin.css')
    <style type="text/css">
        input[type="text"] {
            color: black;
            width: 400px;
            height: 30px;
            border-radius: 5px;
            padding-left: 10px;
        }

        .div_deg{
            justify-content: center;
            align-items: center;
            display: flex;
            padding: 20px;
            
        }

        .table_deg{
            border: 1px solid white;
            margin-top: 20px;
            margin: auto;
            text-align: center;
            width: 50%;
        }

        th {
            background-color: skyblue;
            padding: 10px;
            fontweight: bold;
            fontsize: 20px;
            color:white;
           
        }
        td {
            padding: 10px;
            font-size: 16px;
            color: white;
           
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
          <h1 style = "color:white">Add Category</h1>
        <div class="div_deg">
            <form action="{{url('add_category')}}" method="post">
                @csrf
                <!-- CSRF token for security -->
                <div>
                <input type="text" name="category">
                
                <input type="submit" class="btn btn-primary" value="Add Category">
               </div>
               
            </form>
        </div>

        <div>
            <table class="table_deg">
                <tr>
                    <th>Category Name</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>

                @foreach($data as $data)
                <tr>
                    <td>{{$data->category_name}}</td>
                    <td><a class="btn btn-success" href="{{url('edit_category',$data->id)}}">Edit</a></td>
                    <td>
                        <a class="btn btn-danger" onClick="confirmation(event)" href="{{url('delete_category',$data->id)}}">Delete</a>
                    </td>
                </tr>
                @endforeach
                
                
            </table>
        </div>

      </div>
    </div>

    <!-- JavaScript files-->

    @include('admin.adminjs')
    <!-- End of JavaScript files-->
  </body>
</html> 