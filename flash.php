<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "template/header-links.php"; ?>
    <title>Flash_Market</title>

    <style>
    .category-title {
        font-size: 44px;
        font-weight: 600;
        font-family: 'Lato', sans-serif;
        color: rgba(253, 139, 0, 1);
        margin-bottom: 15px;
        text-align: center;
        text-shadow: 2px 2px 4px rgba(251, 110, 28, 0.7);
    }

    /* General Wrapper */
    .category-wrapper {
        width: 98%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        margin-top: 20px;
        margin-left: 15px;
        background: linear-gradient(135deg, #001122, #002244);
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(255, 0, 0, 0.7);
        padding: 20px 0;
    }

    .category-container {
        position: relative;
        width: 100%;
        margin-bottom: 30px;
        overflow: hidden;
    }

    /* Common Row Style */
    .items-set {
        display: flex;
        gap: 50px;
        overflow-x: auto;
        overflow-y: hidden;
        white-space: nowrap;
        padding: 20px;
        cursor: grab;
        user-select: none;
        scrollbar-width: none;
        justify-content: center;
        box-sizing: border-box;
    }

    #items-set-2 {
        gap: 40px;
        margin-left: 5px;
    }

    /* Second Row — Larger Items */
    #items-set-2 .round-image {
        width: 120px;
        height: 120px;
    }

    #items-set-2 .img-text {
        font-size: 13px;
        font-weight: 600;
    }

    #items-set-2 .c-item {
        min-width: 150px;
    }

    .c-item {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        min-width: 130px;
    }

    .c-item:hover {
        transform: translateY(-8px);
    }

    .c-item a {
        text-decoration: none;
        color: white;
    }

    .c-item a:hover {
        color: #a8e0ff;
    }

    .round-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 20px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .round-image:hover {
        transform: scale(1.05);
        box-shadow: 0 0 20px rgba(168, 224, 255, 0.8);
    }

    .img-text {
        font-size: 13px;
        margin-top: 10px;
        color: #ffffff;
        font-weight: 500;
    }

    /* Pause on Hover */
    .items-set:hover {
        animation-play-state: paused;
    }

    /* Mobile View */
    @media only screen and (max-width: 768px) {
        .round-image {
            width: 60px;
            height: 60px;
            border-radius: 15px;
        }

        #items-set-2 .round-image {
            width: 75px;
            height: 75px;
        }

        .img-text {
            font-size: 9px;
        }

        #items-set-2 .img-text {
            font-size: 9px;
        }

        .c-item {
            min-width: 70px;
        }

        #items-set-2 .c-item {
            min-width: 85px;
        }

        .items-set,
        #items-set-2 {
            gap: 20px;
        }
    }
    </style>
</head>

<body>
    <header>
        <?php include "template/header.php"; ?>
    </header>

    <div class="category-wrapper">
        <div class="category-title">
            <b> SHOP BY CATEGORY</b>
        </div>

        <!-- === FIRST ROW === -->
        <div class="category-container">
            <div class="items-set" id="items-set-1">
                <div class="c-item"><a href="./women_ethnics.php"><img src="./image/women&ethnic.jpeg"
                            class="round-image">
                        <p class="img-text">WOMEN'S ETHNIC</p>
                    </a></div>
                <div class="c-item"><a href="./women_western.php"><img src="./image/western-women.jpg"
                            class="round-image">
                        <p class="img-text">WOMEN'S WESTERN FASHION</p>
                    </a></div>
                <div class="c-item"><a href="./women_casuals.php"><img src="./image/casual-women.jpg"
                            class="round-image">
                        <p class="img-text">WOMEN'S CASUALS</p>
                    </a></div>
                <div class="c-item"><a href="./men&ethnics.php"><img src="./image/products/kurta-main.jpg"
                            class="round-image">
                        <p class="img-text">MEN'S ETHNIC</p>
                    </a></div>
                <div class="c-item"><a href="./mens_western.php"><img src="./image/western-men.jpg" class="round-image">
                        <p class="img-text">MEN'S WESTERN FASHION</p>
                    </a></div>
                <div class="c-item"><a href="./men_casuals.php"><img src="./image/mens&casual.jpg" class="round-image">
                        <p class="img-text">MEN'S CASUALS</p>
                    </a></div>
                <div class="c-item"><a href="./winter.php"><img src="./image/products/winter-jacket-main.jpg"
                            class="round-image">
                        <p class="img-text">WINTER</p>
                    </a></div>
                <div class="c-item"><a href="./jewelry.php"><img src="./image/jewelry.jpg" class="round-image">
                        <p class="img-text">JEWELRY</p>
                    </a></div>
            </div>
        </div>

        <!-- === SECOND ROW === -->
        <div class="category-container">
            <div class="items-set" id="items-set-2">
                <div class="c-item"><a href="./beauty&cosmetics.php"><img src="./image/beauty&cosmetics.jpg"
                            class="round-image">
                        <p class="img-text">BEAUTY & COSMETICS</p>
                    </a></div>
                <div class="c-item"><a href="./kids_style.php"><img src="image/kids.jpg" class="round-image">
                        <p class="img-text">KID'S STYLE</p>
                    </a></div>
                <div class="c-item"><a href="./home_decore.php"><img src="./image/home_decore.jpg" class="round-image">
                        <p class="img-text">HOME DECORE</p>
                    </a></div>
                <div class="c-item"><a href="./footwears.php"><img src="./image/footwears.jpg" class="round-image">
                        <p class="img-text">FOOTWEARS</p>
                    </a></div>
                <div class="c-item"><a href="./mobiles&laptop.php"><img src="./image/mobiles&laptop.jpg"
                            class="round-image">
                        <p class="img-text">MOBILES & LAPTOP</p>
                    </a></div>
                <div class="c-item"><a href="./bags.php"><img src="./image/bags.jpg" class="round-image">
                        <p class="img-text">BAGS COLLECTION</p>
                    </a></div>
                <div class="c-item"><a href="./electronics.php"><img src="./image/electronics.jpg" class="round-image">
                        <p class="img-text">ELECTRONICS</p>
                    </a></div>

                <div class="c-item"><a href="./books.php"><img src="image/books.jpeg" class="round-image">
                        <p class="img-text">BOOKS</p>
                    </a></div>
            </div>
        </div>
    </div>
</body>

</html>
