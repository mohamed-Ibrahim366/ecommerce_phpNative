<?php
$title = "Product Details";
include_once "layouts/header.php";
include_once "layouts/nav.php";
include_once "layouts/breadcrumb.php";
include_once "app/models/Product.php";


if ($_GET) {
    if (isset($_GET['id'])) {
        if (is_numeric($_GET['id'])) {
            // check if id exists in your db
            $productObject = new Product;
            $productObject->setId($_GET['id']);
            $productObject->setStatus(1);
            $productData = $productObject->searchOnId();
            if ($productData) {
                $product = $productData->fetch_object();
                $product_subcategoryId= $product->subCategory_id;
            } else {
                header('location:layouts/errors/404.php');
                die;
            }
        } else {
            header('location:layouts/errors/404.php');
            die;
        }
    } else {
        header('location:layouts/errors/404.php');
        die;
    }
} else {
    header('location:layouts/errors/404.php');
    die;
}
// print_r($product);
// avg rating
// count reviews
// + product details => (id,category_name,id,subcategory_name,id,brand_name)
// print_r($product);die;
// specs
// get reviews
// optional : add review
// opational : related products
?>
<!-- Product Deatils Area Start -->
<div class="product-details pt-100 pb-95">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="product-details-img">
                    <img class="zoompro" src="assets/img/product/<?= $product->image ?>" />
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="product-details-content">
                    <h4><?= $product->name_en ?></h4>
                    <div class="rating-review">
                        <div class="pro-dec-rating">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $product->reviews_avg) {
                                    echo "<i class='ion-android-star-outline theme-star'></i>";
                                } else {
                                    echo "<i class='ion-android-star-outline'></i>";
                                }
                            }
                            ?>
                        </div>
                        <div class="pro-dec-review">
                            <ul>
                                <li><?= $product->reviews_count ?> Reviews </li>
                                <li> Add Your Reviews</li>
                            </ul>
                        </div>
                    </div>
                    <span>$ <?= number_format($product->price, 2) ?></span>
                    <!-- 
                        quantity = 0 -> out of stock in danger
                        quantity >= 1 , <= 5 -> instock(qunatity) in warning
                        quantity >5 -> instock in success
                     -->
                    <?php
                    if ($product->quantity == 0) {
                        $message = "Out Of Stock";
                        $color = "danger";
                    } elseif ($product->quantity >= 1 && $product->quantity <= 5) {
                        $message = "In Stock($product->quantity)";
                        $color = "warning";
                    } else {
                        $message = "In Stock";
                        $color = "success";
                    }
                    ?>
                    <div class="in-stock">
                        <p>Available: <span class="text-<?= $color ?>"><?= $message ?></span></p>
                    </div>
                    <p><?= $product->desc_en ?></p>
                    <div class="pro-dec-feature">
                        <!-- specs -->
                        <ul>
                            <?php
                            $specsData = $productObject->getSpecs();
                            if ($specsData) {
                                $specs = $specsData->fetch_all(MYSQLI_ASSOC);
                                foreach ($specs as $key => $spec) {
                                    echo "<li> {$spec['spec_en']} </li>";
                                }
                            }
                            ?>


                        </ul>
                    </div>
                    <div class="quality-add-to-cart">
                        <div class="quality">
                            <label>Qty:</label>
                            <input class="cart-plus-minus-box" type="text" name="qtybutton" value="02">
                        </div>
                        <div class="shop-list-cart-wishlist">
                            <a title="Add To Cart" href="#">
                                <i class="icon-handbag"></i>
                            </a>
                            <a title="Wishlist" href="#">
                                <i class="icon-heart"></i>
                            </a>
                        </div>
                    </div>
                    <div class="pro-dec-categories">
                        <ul>
                            <li class="categories-title">Categories:</li>
                            <li><a href="#"><?= $product->category_name_en; ?>,</a></li>
                            <li><a href="shop.php?sub=<?= $product->subcategory_id; ?>"><?= $product->subcategory_name_en; ?>, </a></li>
                            <li><a href="#"><?= $product->brand_name_en; ?></a></li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Product Deatils Area End -->
<div class="description-review-area pb-70">
    <div class="container">
        <div class="description-review-wrapper">
            <div class="description-review-topbar nav text-center">
                <a class="active" data-toggle="tab" href="#des-details1">Description</a>
                <a data-toggle="tab" href="#des-details3">Review</a>
            </div>
            <div class="tab-content description-review-bottom">
                <div id="des-details1" class="tab-pane active">
                    <div class="product-description-wrapper">
                        <p><?= $product->desc_en ?></p>
                    </div>
                </div>

                <div id="des-details3" class="tab-pane">
                    <div class="rattings-wrapper">
                        <?php
                        $reviewsResult = $productObject->getReviews();
                        if ($reviewsResult) {
                            $reviews = $reviewsResult->fetch_all(MYSQLI_ASSOC);
                            foreach ($reviews as $key => $review) { ?>
                                <div class="sin-rattings">
                                    <div class="star-author-all">
                                        <div class="ratting-star f-left">
                                            <?php
                                            for ($i = 1; $i <=  $review['value']; $i++) {
                                                echo "<i class='ion-star theme-color'></i>";
                                            }
                                            for ($i = 1; $i <=  5 - $review['value']; $i++) {
                                                echo "<i class='ion-android-star-outline'></i>";
                                            }
                                            ?>
                                            <span>(<?= $review['value'] ?>)</span>
                                        </div>
                                        <div class="ratting-author f-right">
                                            <h3><?= $review['full_name'] ?></h3>
                                            <span><?= $review['created_at'] ?></span>
                                        </div>
                                    </div>
                                    <p>
                                        <?= $review['comment'] ?>
                                    </p>
                                </div>
                        <?php
                            }
                        } else {
                            echo "<div class='alert alert-warning' > No Reviews Yet </div>";
                        } ?>
                    </div>
                    <?php
                    if (isset($_SESSION['user'])) {
                    ?>
                        <div class="ratting-form-wrapper">
                            <h3>Add your Comments :</h3>
                            <div class="ratting-form">
                                <form action="#">
                                    <div class="star-box">
                                        <h2>Rating:</h2>
                                        <div class="ratting-star">
                                            <i class="ion-star theme-color"></i>
                                            <i class="ion-star theme-color"></i>
                                            <i class="ion-star theme-color"></i>
                                            <i class="ion-star theme-color"></i>
                                            <i class="ion-star"></i>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="rating-form-style mb-20">
                                                <input placeholder="Name" type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="rating-form-style mb-20">
                                                <input placeholder="Email" type="text">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="rating-form-style form-submit">
                                                <textarea name="message" placeholder="Message"></textarea>
                                                <input type="submit" value="add review">
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="product-area pb-100">
    <div class="container">
        <div class="product-top-bar section-border mb-35">
            <div class="section-title-wrap">
                <h3 class="section-title section-bg-white">Related Products</h3>
            </div>
        </div>

        <div class="row">
            <?php 
            $productObject->setSubcategory_id($product_subcategoryId);
            $relatedProducts = $productObject->getProductsBySub();
            
            if ($relatedProducts) {
                if($relatedProducts->num_rows!=1 ){
                $relatedProducts = $relatedProducts->fetch_all(MYSQLI_ASSOC);
                foreach ($relatedProducts as $product) {
                    // Basic data validation
                    $product_id = $product['id'] ?? 0;
                    // print_r($_GET['id']);die;
                    if($product_id == $_GET['id'])
                    {
                        continue;
                    }else{
                        $product_name = htmlspecialchars($product['name'] ?? 'Product Name');
                        $product_image = isset($product['image']) ? "assets/img/product/{$product['image']}" : 'placeholder.jpg';
            ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="product-wrapper card h-100">
                            <div class="product-img position-relative">
                                <a href="product-details.php?id=<?= $product_id ?>">
                                    <img src="<?= $product_image ?>" 
                                        alt="<?= $product_name ?>" 
                                        class="img-fluid card-img-top"
                                        style="height: 250px; object-fit: cover;">
                                </a>
                                <div class="product-action position-absolute top-0 end-0 p-2">
                                    <a class="action-wishlist text-dark" href="#" title="Wishlist">
                                        <i class="ion-android-favorite-outline"></i>
                                    </a>
                                    <a class="action-cart text-dark" href="#" title="Add To Cart">
                                        <i class="ion-ios-shuffle-strong"></i>
                                    </a>
                                    <a class="action-compare text-dark" href="#" data-bs-toggle="modal" data-bs-target="#quickViewModal" title="Quick View">
                                        <i class="ion-ios-search-strong"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="product-title card-title">
                                    <a href="product-details.php?id=<?= $product_id ?>" class="text-decoration-none text-dark">
                                        <?= $product_name ?>
                                    </a>
                                </h5>
                                <div class="product-price-wrapper">
                                        <span class="text-primary fw-bold">$<?= number_format($product['price'], 2) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php 
                    }}
                }else{
                    echo '<div class="col-12 text-center"><p class="text-muted">No related products found.</p></div>';
                }
            } else {
                echo '<div class="col-12 text-center"><p class="text-muted">No related products found.</p></div>';
            }
            ?>
        </div>
    </div>
</div>

<style>
    .product-wrapper {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #eee;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .product-wrapper:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    .product-action {
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .product-wrapper:hover .product-action {
        opacity: 1;
    }
    
    .product-img::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 40%;
        background: linear-gradient(transparent, rgba(0,0,0,0.1));
    }
</style>
<?php
include_once "layouts/footer.php";
include_once "layouts/footer-scripts.php";
?>