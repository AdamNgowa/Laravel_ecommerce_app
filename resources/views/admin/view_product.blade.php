<!DOCTYPE html>
<html>
  @include('admin.css')
  <head>
    <style type="text/css">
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
            width: auto;
            min-width: 300px;
            max-width: 100%;
            table-layout: auto;
        }

        th{
            background-color: skyblue;
            padding: 10px;
            font-weight: bold;
            font-size: 15px;
            color: white;
        }
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        td{
            color: white;
            padding: 10px;
        }
        h1{
            color: white;
        }
        input[type="search"] {
            width: 200px;
            height: 30px;
            border-radius: 5px;
            padding-left: 10px;
            
        }
        .search_form {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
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
             <h1>Products</h1>

            <!-- Search form -->
            <div class="search_form">
             <form action="{{url('product_search')}}" method="get">
                <input type="search" name="search" placeholder="Search for products">
                <input type="submit" class ="btn btn-success"value="Search">
            </form>
            </div>


          <div class="div_deg">
            
            <table class="table_deg">
                <tr>
                    <th>Product Title</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Image</th>
                    <th>Delete</th>
                    <th>Edit</th>
                </tr>
                @foreach($product as $products)
                <tr>
                    <td>{{$products->title}}</td>
                    <td >{!!Str::limit($products->description,50)!!}</td>
                    <td>{{$products->category}}</td>
                    <td>{{$products->price}}</td>
                    <td>{{$products->quantity}}</td>
                    <td>
                        <img height="100" width="100" src="products/{{$products->image}}">
                    </td>
                    <td>
                        <a onClick="confirmation(event)" class = "btn btn-danger" href="{{url('delete_product',$products->id)}}">Delete</a>
                    </td>
                    <td>
                        <a class = "btn btn-success" href="{{url('update_product',$products->id)}}">Update</a>
                    </td>
                </tr>
                @endforeach 
            </table>
           
          </div>
          <div class="pagination">
            {{$product->onEachSide(1)->links()}}
          </div>
           
      </div>
    </div>
    <!-- JavaScript files-->
    @include('admin.adminjs')
    <!-- End of JavaScript files-->
  </body>
</html>