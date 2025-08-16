<!DOCTYPE html>
<html>
  @include('admin.css')
  <head>
    <style type="text/css">
        input[type="text"], input[type="number"],input[type="file"], select, textarea {
            color: black;
            width: 400px;
            height: 30px;
            border-radius: 5px;
            padding-left: 10px;
            padding-top: 5px;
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
          <h1>Update Product</h1>          
         
         <div class="div_deg">
          <form action="{{url('edit_product', $data->id)}}" method="post" enctype="multipart/form-data">
           @csrf
          <div>
              <label >Title</label>
              <input type="text" name="title" value="{{$data->title}}" >
            </div>
            <div>
              <label >Description</label>
              <textarea name="description" >{{$data->description}}</textarea>
            </div>
            <div>
              <label >Category</label>
              
              <select name="category" >
                <option>{{$data->category}}</option>
                @foreach($category as $categori)
                  <option value="{{$categori->category_name}}">{{$categori->category_name}}</option>
                @endforeach
              </select>
              
            </div>
            <div>
              <label >Price</label>
              <input type="text" name="price" value="{{$data->price}}" >
            </div>
            <div>
              <label >Quantity</label>
              <input type="text" name="quantity" value="{{$data->quantity}}" >
            </div>
            <div>
              <label >Current Image</label>
              <img src="/products/{{$data->image}}" alt="Product Image" style="width: 100px; height: 100px;">
           
            </div>
            <div>
              <label >New Image</label>
              <input type="file" name="image" >
            <div>
              <input  type="submit" value="Update Product" class="btn btn-success">
            </div>
            </form>

         

        </div>
    </div>
    <!-- JavaScript files-->
    @include('admin.adminjs')
    <!-- End of JavaScript files-->
  </body>
</html>