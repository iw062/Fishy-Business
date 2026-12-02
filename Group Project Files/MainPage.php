
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Fishy Business</title>

    <link rel="stylesheet" href="style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #243746;
            background: linear-gradient(
                rgba(0, 0, 0, 0.22),
                rgba(0, 0, 0, 0.22)
            ),
            url("background.gif") center / cover fixed no-repeat;
        }

        main {
            width: calc(100% - 32px);
            max-width: 960px;
            margin: 40px auto;
            padding: 24px 32px;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 4px 16px rgba(36, 55, 70, 0.2);
        }

        main h2 {
            font-size: 36px;
            text-align: center;
        }

        main p {
            font-size: 18px;
            line-height: 1.4;
        }

        .featured-fish {
            margin-top: 48px;
        }

        .featured-fish h2 {
            margin-bottom: 24px;
            text-align: center;
        }

        .fish-grid {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(220px, 1fr)
            );
            gap: 24px;
        }

        .fish-card {
            overflow: hidden;
            border-radius: 12px;
            background: #f2f7fc;
            box-shadow: 0 4px 12px rgba(36, 55, 70, 0.12);
        }

        .fish-card img {
            display: block;
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .fish-card h3 {
            margin: 0;
            padding: 16px;
            font-size: 22px;
            background: #777;
            color: #fff;
        }

        .store-callout {
            margin: 32px 0 0;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
        }

        .store-callout a {
            color: #1E3A5F;
            text-decoration: none;
        }

        .store-callout a:hover {
            color: #E3B448;
            text-decoration: underline;
        }

        .about-us {
            margin-top: 48px;
        }

        .about-us h2 {
            margin-bottom: 24px;
        }
    </style>
</head>

<body>

    <?php include 'header.php'; ?>

    <main>

        <h2>Welcome to Fishy Business!</h2>

        <p>
            We are here for all of your fishy needs!
            Whether you want a pet, a snack, or something
            to put on your wall, we've got you covered!

            We carry a wide range of fish from standard
            fish to exotic species to fish that may not
            even exist in the wild.

            Anything fishy you want, we have it.
            Check out our selection in our store or
            look at our featured items.
        </p>

        <section class="featured-fish"
                 aria-labelledby="featured-fish-title">

            <h2 id="featured-fish-title">Featured Fish</h2>

            <div class="fish-grid">

                <article class="fish-card">
                    <img src="images/catfish.jpg" alt="Catfish">
                    <h3>Catfish</h3>
                </article>

                <article class="fish-card">
                    <img src="images/goldfishcracker.jpg" alt="Goldfish">
                    <h3>Goldfish</h3>
                </article>

                <article class="fish-card">
                    <img src="images/koifish.jpg" alt="Koi Fish">
                    <h3>Koi</h3>
                </article>

                <article class="fish-card">
                    <img src="images/lionfish.jpg" alt="Lionfish">
                    <h3>Lionfish</h3>
                </article>

                <article class="fish-card">
                    <img src="images/mcfish.webp" alt="Pixel Fish">
                    <h3>Pixel Fish</h3>
                </article>

                <article class="fish-card">
                    <img src="images/salmon.jpg" alt="Salmon">
                    <h3>Salmon</h3>
                </article>

            </div>

            <p class="store-callout">
                <a href="FishProducts.php">Visit our store!</a>
            </p>

        </section>

        <section class="about-us"
                 aria-labelledby="about-us-title">

            <h2 id="about-us-title">About Us</h2>

            <p>
                Fishy Business was founded in 20XX by
                two best friends Gilbert and Finnegan
                who both shared a passion for fishing.

                They both grew tired of their dead end
                jobs and decided to take a risk and
                start their own business.

                Fishy Business has been going strong
                and serving people for many years.
            </p>

            <div class="fish-grid">

                <article class="fish-card">
                    <img src="gillbert.jpg" alt="Gilbert">
                    <h3>Gilbert</h3>
                </article>

                <article class="fish-card">
                    <img src="finnegan.jpg" alt="Finnegan">
                    <h3>Finnegan</h3>
                </article>

            </div>

        </section>

    </main>

</body>
</html>
