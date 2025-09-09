<!DOCTYPE html>
<html>

    <head>
        @include("home.css")
    </head>

    <body>
        <div class="hero_area">

            <!-- header section strats -->
            @include("home.header")
            <!-- end header section -->

        </div>
        <!-- end hero area -->
        <section>
            <div class="heading_container heading_center">
                <h2>
                    Why Us
                </h2>
                <p style="padding: 30px;text-align:center">

                    At our consumer electronics store, we go beyond just selling gadgets—we deliver innovation, quality,
                    and trust. From the latest smartphones and laptops to smart home devices and accessories, we
                    carefully curate products from top brands to ensure you get the best in technology. With competitive
                    prices, secure shopping, fast shipping, and dedicated customer support, we make it easy and reliable
                    for you to upgrade your tech life with confidence.

                </p>
            </div>
        </section>

        <!-- contact section -->
        @include("home.contact")

        <!-- end contact section -->

        <!-- info section -->
        @include("home.footer")
        <!-- end info section -->

    </body>

</html>
