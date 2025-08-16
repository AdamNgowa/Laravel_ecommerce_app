<!DOCTYPE html>
<html>
  @include('admin.css')
  <head>
    <style type="text/css">
        table{
            width: 100%;
            border-collapse: collapse;
            border: 2px solid white;
            text-align: center;
            color:white;
        }

        th{
            background-color:skyblue;
            padding: 10px;
            font-size: 15px;
            font-weight: bold;
        }
        td{
          border: 1px solid white;
          padding: 5px;
        }

        .table_center{
            display: flex;
            justify-content: center;
            align-items: center;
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
            <div class="table_center">
                <table>
            <tr>
                <th>Customer Name</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Product Title</th>
                <th>Price</th>
                <th>Image</th>
                <th>Status</th>
                <th>Change status</th> 
                <th>Print PDF</th>              
            </tr>

            @foreach($data as $data)
            <tr>
            <td>{{$data->name}}</td>
            <td>{{$data->rec_address}}</td>
            <td>{{$data->phone}}</td>
            <td>{{$data->product->title}}</td>
            <td>{{$data->product->price}}</td>
            <td>
                <img height="100" width="100" src="/products/{{$data->product->image}}" >
            </td>
            <td>
             {{ $data->status }}
            </td>
            <td>
              <a  class = "btn btn-primary" href="{{url('on_the_way',$data->id)}}">On the way</a>
              <a class = "btn btn-success" href="{{url('delivered',$data->id)}}">Delivered</a>
            </td>
            <td>
              <a class ="btn btn-secondary" href="{{url('print_pdf',$data->id)}}">Print PDF</a>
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