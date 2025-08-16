<!DOCTYPE html>
<html>

    <head>
        @include('home.css')
        <style type="text/css">
            .div_deg {
                justify-content: center;
                align-items: center;
                display: flex;
                padding: 20px;
            }

            table {
                width: 40%;
                border-collapse: collapse;
                border: 2px solid black;

            }

            th,
            td {
                border: 1px solid black;
                padding: 8px;
                text-align: left;
            }

            th {
                background-color: #f2f2f2;
            }

            .cart_value {
                text-align: center;
                justify-content: center;
                align-items: center;
                padding: 50px;


            }

            .order_deg {
                margin-top: 1-px;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            label {
                display: inline-block;
                width: 150px;
            }

            .div_gap {
                padding: 20px;
            }
        </style>
    </head>

    <body>
        <div class="hero_area">
            <!-- header section strats -->
            @include('home.header')
            <!-- end header section -->
        </div>



        <div class="div_deg">

            <table>
                <tr>
                    <th>Product Title</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Remove</th>
                </tr>

                <?php
                $value = 0;
                ?>

                @foreach ($cart as $cart)
                    <tr>
                        <td>{{ $cart->product->title }}</td>
                        <td>${{ $cart->product->price }}</td>
                        <td>
                            <img height="100" width="100" src="/products/{{ $cart->product->image }}" alt="">
                        </td>
                        <td>
                            <a class="btn btn-danger" href="{{ url('cart_delete', $cart->id) }}">Remove</a>
                        </td>

                    </tr>

                    <?php
                    $value = $value + $cart->product->price;
                    ?>
                @endforeach

            </table>
        </div>
        <div class="cart_value">
            <h3>Total Price: ${{ $value }}</h3>
        </div>


        <div class="order_deg">
            <form action="{{ url('confirm_order') }}" method="POST">
                @csrf
                <div class="div_gap">
                    <label>Reciever Name:</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}">
                </div>
                <div class="div_gap">
                    <label>Reciever Address:</label>
                    <textarea name="address">{{ Auth::user()->address }}</textarea>
                </div>
                <div class="div_gap">
                    <label>Reciever Phone:</label>
                    <input type="text" name="phone" value="{{ Auth::user()->phone }}">
                </div>
                <div class="div_gap">
                    <input class="btn btn-success" type="submit" value="Cash On Delivery">
                    <a class="btn btn-primary" href="{{ url('stripe', $value) }}">Pay Using Card</a>
                </div>
            </form>
        </div>



        <!-- info section -->
        @include('home.footer')
        <!-- end info section -->




    </body>

</html>
