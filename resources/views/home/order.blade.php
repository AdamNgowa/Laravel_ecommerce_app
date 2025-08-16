<!DOCTYPE html>
<html>

<head>
  @include('home.css');
  <style>
    .div_center{
        justify-content:center;
        align-items:center;
        margin:60px;
        display:flex;
    }

    table{
        border:2px solid black;
        width:800px;
        text-align:center;
    } 

    th, td {
      border: 1px solid black;
      padding: 8px;
      text-align: left;
    }

    th {
      background-color: #f2f2f2;
    }
  </style>
</head>

<body>
  <div class="hero_area">

    <!-- header section strats -->
    @include('home.header')
    <!-- end header section -->

     <div class="div_center">
    <table>
        <tr>
            <th>Product Name</th>
            <th>Price</th>
            <th>Delivery Status</th>
            <th>Image</th>
        </tr>
        @foreach($order as $order)
        <tr>
            <td>{{$order->name}}</td>
            <td>{{$order->product->price}}</td>
            <td>{{$order->status}}</td>
            <td>
                <img src="/products/{{$order->product->image}}" width="100" height="100">
            </td>
            
        </tr>
        @endforeach
    </table>
  </div>
  </div>
  
  

  

  <!-- info section -->
  @include('home.footer')
  <!-- end info section -->


  

</body>

</html>