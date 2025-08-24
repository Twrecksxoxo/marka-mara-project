<?php
require_once 'includes/functions.php';
if (!isset($_GET['id'])) {
    echo '<p>Product not found.</p>';
    require_once 'includes/footer.php';
    exit;
}
$id = intval($_GET['id']);
global $conn;
$stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
if (!$product) {
    echo '<p>Product not found.</p>';
    require_once 'includes/footer.php';
    exit;
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review']) && is_logged_in()) {
    $rating = intval($_POST['rating']);
    $review_text = trim($_POST['review_text']);
    
    if ($rating >= 1 && $rating <= 5 && !empty($review_text)) {
        $user_id = $_SESSION['user_id'];
        
        // Check if user already reviewed this product
        $check_stmt = $conn->prepare('SELECT id FROM product_reviews WHERE user_id = ? AND product_id = ?');
        $check_stmt->bind_param('ii', $user_id, $id);
        $check_stmt->execute();
        
        if ($check_stmt->get_result()->num_rows == 0) {
            $insert_stmt = $conn->prepare('INSERT INTO product_reviews (product_id, user_id, rating, review_text, is_approved) VALUES (?, ?, ?, ?, 1)');
            $insert_stmt->bind_param('iiis', $id, $user_id, $rating, $review_text);
            $insert_stmt->execute();
            $success_message = "Review submitted successfully!";
        } else {
            $error_message = "You have already reviewed this product.";
        }
    } else {
        $error_message = "Please provide a valid rating and review text.";
    }
}

// Get product reviews
$reviews_stmt = $conn->prepare('
    SELECT pr.*, u.username 
    FROM product_reviews pr 
    JOIN users u ON pr.user_id = u.id 
    WHERE pr.product_id = ? AND pr.is_approved = 1 
    ORDER BY pr.created_at DESC
');
$reviews_stmt->bind_param('i', $id);
$reviews_stmt->execute();
$reviews = $reviews_stmt->get_result();

// Calculate average rating
$avg_stmt = $conn->prepare('SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM product_reviews WHERE product_id = ? AND is_approved = 1');
$avg_stmt->bind_param('i', $id);
$avg_stmt->execute();
$rating_data = $avg_stmt->get_result()->fetch_assoc();
$avg_rating = round($rating_data['avg_rating'], 1);
$total_reviews = $rating_data['total_reviews'];

// Check if user has already reviewed
$user_reviewed = false;
if (is_logged_in()) {
    $check_user_stmt = $conn->prepare('SELECT id FROM product_reviews WHERE user_id = ? AND product_id = ?');
    $check_user_stmt->bind_param('ii', $_SESSION['user_id'], $id);
    $check_user_stmt->execute();
    $user_reviewed = $check_user_stmt->get_result()->num_rows > 0;
}

require_once 'includes/header.php';
?>
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
             <!-- Enhanced Product Details Container -->
       <div class="product-details-container">
         <div class="card shadow-xl border-0" style="border-radius: 25px; overflow: hidden; background: linear-gradient(135deg, #fff, #fafbfc); box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
           <!-- Decorative Elements -->
           <div class="card-decoration-top" style="position:absolute;top:0;right:0;width:120px;height:120px;background:linear-gradient(135deg, rgba(231,84,128,0.03), rgba(255,107,157,0.03));border-radius:0 25px 0 120px;z-index:1;"></div>
           <div class="card-decoration-bottom" style="position:absolute;bottom:0;left:0;width:100px;height:100px;background:linear-gradient(135deg, rgba(255,193,7,0.03), rgba(255,140,0,0.03));border-radius:0 100px 0 25px;z-index:1;"></div>
           
           <div class="row g-0 align-items-center" style="position:relative;z-index:2;">
             <!-- Product Image Section -->
             <div class="col-md-5 p-5 text-center" style="background: linear-gradient(135deg, #f8f9fa, #ffffff); border-radius: 25px 0 0 25px; position:relative;">
               <div class="image-container" style="position:relative;display:inline-block;">
                 <?php if ($product['image']): ?>
                   <img src="<?php echo e($product['image']); ?>" class="img-fluid product-image" alt="<?php echo e($product['name']); ?>" 
                        style="max-height:350px;object-fit:contain;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.1);transition:all 0.4s ease;">
                 <?php else: ?>
                   <div class="no-image-placeholder" style="height:280px;width:280px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, #f8f9fa, #e9ecef);border-radius:20px;margin:0 auto;box-shadow:0 5px 15px rgba(0,0,0,0.08);">
                     <i class="fas fa-image" style="color:#ccc;font-size:3rem;"></i>
                   </div>
                 <?php endif; ?>
                 
                 <!-- Image Badge -->
                 <div class="image-badge" style="position:absolute;top:-10px;right:-10px;background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;padding:0.5rem 1rem;border-radius:15px;font-size:0.8rem;font-weight:600;box-shadow:0 4px 15px rgba(231,84,128,0.3);">
                   <i class="fas fa-star me-1"></i>Premium
                 </div>
               </div>
             </div>
             
             <!-- Product Info Section -->
             <div class="col-md-7 p-5">
               <!-- Product Header -->
               <div class="product-header mb-4">
                 <div class="product-category mb-2">
                   <span class="category-badge" style="background:linear-gradient(135deg, rgba(231,84,128,0.1), rgba(255,107,157,0.1));color:#e75480;padding:0.4rem 1rem;border-radius:20px;font-size:0.85rem;font-weight:600;">
                     <i class="fas fa-tag me-1"></i>Featured Product
                   </span>
                 </div>
                 <h1 class="product-title" style="font-family:'Dancing Script',cursive;color:#e75480;font-size:2.5rem;font-weight:700;line-height:1.1;margin-bottom:0.5rem;"><?php echo e($product['name']); ?></h1>
                 
                 <!-- Enhanced Rating Display -->
                 <div class="rating-section mb-3">
                   <div class="d-flex align-items-center gap-3">
                     <div class="stars-display">
                       <?php for ($i = 1; $i <= 5; $i++): ?>
                         <span style="color: <?php echo $i <= $avg_rating ? '#ffc107' : '#e4e5e9'; ?>; font-size: 1.3rem; text-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-right:2px;">★</span>
                       <?php endfor; ?>
                     </div>
                     <div class="rating-info">
                       <span style="font-size:1.1rem;font-weight:600;color:#333;"><?php echo $avg_rating; ?>/5</span>
                       <span style="color:#666;margin-left:0.5rem;font-weight:500;">(<?php echo $total_reviews; ?> reviews)</span>
                     </div>
                     <div class="rating-badge" style="background:linear-gradient(135deg, #ffc107, #ff8c00);color:#fff;padding:0.3rem 0.8rem;border-radius:8px;font-size:0.85rem;font-weight:600;">
                       <?php echo round(($avg_rating/5)*100); ?>% Satisfaction
                     </div>
                   </div>
                 </div>
               </div>
               
               <!-- Product Description -->
               <div class="product-description mb-4">
                 <div class="description-container" style="background:linear-gradient(135deg, rgba(231,84,128,0.02), rgba(255,107,157,0.02));padding:1.5rem;border-radius:15px;border-left:4px solid #e75480;">
                   <p style="color:#444;font-size:1.1rem;line-height:1.7;margin:0;font-weight:400;"><?php echo e($product['description']); ?></p>
                 </div>
               </div>
               
               <!-- Price Section -->
               <div class="price-section mb-4">
                 <div class="price-container" style="display:flex;align-items:center;gap:1rem;">
                   <div class="current-price">
                     <span style="font-size:2.2rem;font-weight:700;color:#e75480;text-shadow:0 2px 4px rgba(231,84,128,0.1);">$<?php echo number_format($product['price'], 2); ?></span>
                   </div>
                   <div class="price-badge" style="background:linear-gradient(135deg, #28a745, #20c997);color:#fff;padding:0.4rem 1rem;border-radius:12px;font-size:0.9rem;font-weight:600;">
                     <i class="fas fa-check-circle me-1"></i>In Stock
                   </div>
                 </div>
               </div>
               
               <!-- Purchase Section -->
               <div class="purchase-section">
                 <?php if (is_logged_in()): ?>
                   <form method="post" action="cart.php" class="purchase-form">
                     <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                     
                     <div class="form-row" style="display:flex;align-items:end;gap:1.5rem;margin-bottom:1.5rem;">
                       <div class="quantity-section">
                         <label for="quantity" class="form-label" style="font-weight:600;color:#555;margin-bottom:0.8rem;font-size:0.95rem;">
                           <i class="fas fa-shopping-cart me-1"></i>Quantity
                         </label>
                         <div class="quantity-input-container" style="position:relative;">
                           <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control quantity-input" 
                                  style="width:120px;border-radius:12px;border:2px solid #e9ecef;padding:0.8rem 1rem;font-size:1rem;font-weight:600;text-align:center;transition:all 0.3s ease;">
                           <div class="quantity-controls" style="position:absolute;right:5px;top:50%;transform:translateY(-50%);display:flex;flex-direction:column;gap:2px;">
                             <button type="button" class="quantity-btn" onclick="changeQuantity(1)" style="background:none;border:none;color:#e75480;font-size:0.8rem;cursor:pointer;padding:2px;">
                               <i class="fas fa-chevron-up"></i>
                             </button>
                             <button type="button" class="quantity-btn" onclick="changeQuantity(-1)" style="background:none;border:none;color:#e75480;font-size:0.8rem;cursor:pointer;padding:2px;">
                               <i class="fas fa-chevron-down"></i>
                             </button>
                           </div>
                         </div>
                       </div>
                       
                       <div class="add-to-cart-section">
                         <button type="submit" name="add_to_cart" class="btn add-to-cart-btn" 
                                 style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:600;padding:1rem 2.5rem;border-radius:15px;border:none;font-size:1.1rem;transition:all 0.3s ease;box-shadow:0 6px 20px rgba(231,84,128,0.3);display:flex;align-items:center;gap:0.5rem;">
                           <i class="fas fa-shopping-cart"></i>
                           Add to Cart
                         </button>
                       </div>
                     </div>
                     
                     <!-- Additional Actions -->
                     <div class="additional-actions" style="display:flex;gap:1rem;align-items:center;">
                       <button type="button" class="btn btn-outline" 
                               style="background:transparent;color:#e75480;border:2px solid rgba(231,84,128,0.3);border-radius:12px;padding:0.8rem 1.5rem;font-weight:600;transition:all 0.3s ease;display:flex;align-items:center;gap:0.5rem;">
                         <i class="fas fa-heart"></i>
                         Wishlist
                       </button>
                       <button type="button" class="btn btn-outline" 
                               style="background:transparent;color:#e75480;border:2px solid rgba(231,84,128,0.3);border-radius:12px;padding:0.8rem 1.5rem;font-weight:600;transition:all 0.3s ease;display:flex;align-items:center;gap:0.5rem;">
                         <i class="fas fa-share-alt"></i>
                         Share
                       </button>
                     </div>
                   </form>
                 <?php else: ?>
                   <div class="login-prompt" style="background:linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05));padding:1.5rem;border-radius:15px;text-align:center;border:2px dashed rgba(231,84,128,0.3);">
                     <div class="login-icon mb-3" style="width:60px;height:60px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                       <i class="fas fa-user" style="color:#fff;font-size:1.5rem;"></i>
                     </div>
                     <h5 style="color:#333;font-weight:600;margin-bottom:0.5rem;">Login to Purchase</h5>
                     <p style="color:#666;margin-bottom:1.5rem;">Sign in to add this product to your cart and complete your purchase.</p>
                     <a href="login.php" class="btn" style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:600;padding:0.8rem 2rem;border-radius:12px;text-decoration:none;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(231,84,128,0.3);">
                       <i class="fas fa-sign-in-alt me-2"></i>Login Now
                     </a>
                   </div>
                 <?php endif; ?>
               </div>
             </div>
           </div>
         </div>
       </div>
      
      <!-- Reviews Section -->
      <div class="reviews-section mt-5">
        <!-- Reviews Header -->
        <div class="reviews-header text-center mb-5">
          <h2 style="font-family:'Dancing Script',cursive;color:#e75480;font-size:2.5rem;font-weight:700;margin-bottom:0.5rem;">
            Customer Reviews
          </h2>
          <div class="overall-rating d-flex align-items-center justify-content-center gap-3 mb-3">
            <div class="stars-display">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <span style="color: <?php echo $i <= $avg_rating ? '#ffc107' : '#e4e5e9'; ?>; font-size: 1.8rem; text-shadow: 0 1px 3px rgba(0,0,0,0.1);">★</span>
              <?php endfor; ?>
            </div>
            <div class="rating-text">
              <span style="font-size:1.2rem;font-weight:600;color:#333;"><?php echo $avg_rating; ?>/5</span>
              <span style="color:#666;margin-left:0.5rem;">(<?php echo $total_reviews; ?> reviews)</span>
            </div>
          </div>
          <div class="rating-bar" style="width:200px;height:4px;background:#e4e5e9;border-radius:2px;margin:0 auto;overflow:hidden;">
            <div style="width:<?php echo ($avg_rating/5)*100; ?>%;height:100%;background:linear-gradient(90deg, #ffc107, #ff8c00);border-radius:2px;"></div>
          </div>
        </div>

        <!-- Review Form -->
        <?php if (isset($success_message)): ?>
          <div class="alert alert-success" style="border-radius:15px;border:none;background:linear-gradient(135deg, #d4edda, #c3e6cb);color:#155724;font-weight:500;">
            <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
          </div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
          <div class="alert alert-danger" style="border-radius:15px;border:none;background:linear-gradient(135deg, #f8d7da, #f5c6cb);color:#721c24;font-weight:500;">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
          </div>
        <?php endif; ?>

        <?php if (is_logged_in() && !$user_reviewed): ?>
          <div class="review-form-container mb-5">
            <div class="card" style="border-radius:20px;border:none;box-shadow:0 10px 30px rgba(0,0,0,0.08);background:linear-gradient(135deg, #fff, #f8f9fa);">
              <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                  <div class="review-icon me-3" style="width:50px;height:50px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-pen" style="color:#fff;font-size:1.2rem;"></i>
                  </div>
                  <h4 class="mb-0" style="color:#333;font-weight:600;">Share Your Experience</h4>
                </div>
                
                <form method="post">
                  <div class="mb-4">
                    <label class="form-label" style="font-weight:600;color:#555;margin-bottom:0.8rem;">Your Rating</label>
                    <div class="rating-input-container">
                      <div class="rating-input">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                          <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $i; ?>" required>
                          <label for="star<?php echo $i; ?>" class="star-label">★</label>
                        <?php endfor; ?>
                      </div>
                      <div class="rating-text-hint" style="margin-top:0.5rem;font-size:0.9rem;color:#666;">
                        Click on a star to rate this product
                      </div>
                    </div>
                  </div>
                  
                  <div class="mb-4">
                    <label for="review_text" class="form-label" style="font-weight:600;color:#555;margin-bottom:0.8rem;">Your Review</label>
                    <textarea name="review_text" id="review_text" class="form-control" rows="5" required 
                              placeholder="Tell us about your experience with this product. What did you like? What could be improved?"
                              style="border-radius:12px;border:2px solid #e9ecef;padding:1rem;font-size:0.95rem;resize:none;transition:border-color 0.3s ease;"></textarea>
                  </div>
                  
                  <button type="submit" name="submit_review" class="btn" 
                          style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:600;padding:0.8rem 2rem;border-radius:12px;border:none;font-size:1rem;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(231,84,128,0.3);">
                    <i class="fas fa-paper-plane me-2"></i>Submit Review
                  </button>
                </form>
              </div>
            </div>
          </div>
        <?php elseif (is_logged_in() && $user_reviewed): ?>
          <div class="alert alert-info" style="border-radius:15px;border:none;background:linear-gradient(135deg, #d1ecf1, #bee5eb);color:#0c5460;font-weight:500;">
            <i class="fas fa-info-circle me-2"></i>You have already reviewed this product. Thank you for your feedback!
          </div>
        <?php else: ?>
          <div class="alert alert-info" style="border-radius:15px;border:none;background:linear-gradient(135deg, #d1ecf1, #bee5eb);color:#0c5460;font-weight:500;">
            <i class="fas fa-sign-in-alt me-2"></i>Please <a href="login.php" style="color:#e75480;font-weight:600;text-decoration:none;">login</a> to write a review and share your experience.
          </div>
        <?php endif; ?>
        
                 <!-- Display Reviews -->
         <div class="reviews-list">
           <?php if ($reviews->num_rows > 0): ?>
             <!-- Elegant Section Header -->
             <div class="section-header text-center mb-5">
               <div class="section-divider mb-3" style="width:60px;height:3px;background:linear-gradient(90deg, #e75480, #ff6b9d);margin:0 auto;border-radius:2px;"></div>
               <div class="header-icon mb-3" style="width:80px;height:80px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;box-shadow:0 8px 25px rgba(231,84,128,0.3);">
                 <span style="color:#fff;font-size:3rem;line-height:1;">😊</span>
               </div>
               <h3 style="font-family:'Dancing Script',cursive;color:#e75480;font-size:2.2rem;font-weight:700;margin-bottom:0.5rem;">
                 What Our Customers Say
               </h3>
               <p style="color:#666;font-size:1rem;font-style:italic;margin-bottom:0;">Real experiences from real customers</p>
             </div>
             
             <!-- Reviews Grid -->
             <div class="reviews-grid">
               <?php while ($review = $reviews->fetch_assoc()): ?>
                 <div class="review-item mb-4">
                   <div class="review-card" style="border-radius:20px;border:none;box-shadow:0 8px 25px rgba(0,0,0,0.08);background:linear-gradient(135deg, #fff, #fafbfc);transition:all 0.4s ease;position:relative;overflow:hidden;">
                     <!-- Decorative Elements -->
                     <div class="card-decoration" style="position:absolute;top:0;right:0;width:80px;height:80px;background:linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05));border-radius:0 20px 0 80px;"></div>
                     <div class="quote-icon" style="position:absolute;top:15px;right:15px;color:rgba(231,84,128,0.2);font-size:1.5rem;">
                       <i class="fas fa-quote-right"></i>
                     </div>
                     
                     <div class="card-body p-4">
                       <!-- Review Header -->
                       <div class="review-header d-flex justify-content-between align-items-start mb-4">
                         <div class="reviewer-info d-flex align-items-center">
                           <div class="reviewer-avatar" style="width:55px;height:55px;background:linear-gradient(135deg, #e75480, #ff6b9d);border-radius:50%;display:flex;align-items:center;justify-content:center;margin-right:1rem;box-shadow:0 4px 15px rgba(231,84,128,0.3);border:3px solid #fff;">
                             <span style="color:#fff;font-weight:700;font-size:1.3rem;text-shadow:0 1px 2px rgba(0,0,0,0.1);"><?php echo strtoupper(substr($review['username'], 0, 1)); ?></span>
                           </div>
                           <div class="reviewer-details">
                             <h6 class="mb-1" style="color:#333;font-weight:700;font-size:1.1rem;"><?php echo e($review['username']); ?></h6>
                             <div class="stars mb-1">
                               <?php for ($i = 1; $i <= 5; $i++): ?>
                                 <span style="color: <?php echo $i <= $review['rating'] ? '#ffc107' : '#e4e5e9'; ?>; font-size: 1.1rem; text-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-right:2px;">★</span>
                               <?php endfor; ?>
                             </div>
                             <small style="color:#888;font-size:0.85rem;font-weight:500;">Verified Customer</small>
                           </div>
                         </div>
                         <div class="review-date">
                           <div class="date-badge" style="background:linear-gradient(135deg, #f8f9fa, #e9ecef);padding:0.5rem 1rem;border-radius:12px;text-align:center;">
                             <small style="color:#666;font-size:0.85rem;font-weight:600;"><?php echo date('M d', strtotime($review['created_at'])); ?></small><br>
                             <small style="color:#888;font-size:0.75rem;"><?php echo date('Y', strtotime($review['created_at'])); ?></small>
                           </div>
                         </div>
                       </div>
                       
                       <!-- Review Content -->
                       <div class="review-content">
                         <div class="review-text" style="position:relative;padding-left:1rem;">
                           <div class="quote-line" style="position:absolute;left:0;top:0;bottom:0;width:3px;background:linear-gradient(180deg, #e75480, #ff6b9d);border-radius:2px;"></div>
                           <p class="mb-0" style="color:#444;line-height:1.7;font-size:1rem;font-weight:400;margin:0;text-align:justify;"><?php echo e($review['review_text']); ?></p>
                         </div>
                       </div>
                       
                       <!-- Review Footer -->
                       <div class="review-footer mt-4 pt-3" style="border-top:1px solid rgba(231,84,128,0.1);">
                         <div class="d-flex justify-content-between align-items-center">
                           <div class="rating-badge" style="background:linear-gradient(135deg, #ffc107, #ff8c00);color:#fff;padding:0.3rem 0.8rem;border-radius:8px;font-size:0.85rem;font-weight:600;">
                             <?php echo $review['rating']; ?>/5 Rating
                           </div>
                           <div class="review-actions">
                             <button class="btn btn-sm" style="background:transparent;color:#e75480;border:1px solid rgba(231,84,128,0.3);border-radius:8px;font-size:0.8rem;padding:0.3rem 0.8rem;transition:all 0.3s ease;">
                               <i class="fas fa-thumbs-up me-1"></i>Helpful
                             </button>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
               <?php endwhile; ?>
             </div>
             
             <!-- Reviews Summary -->
             <div class="reviews-summary mt-5">
               <div class="card" style="border-radius:20px;border:none;background:linear-gradient(135deg, rgba(231,84,128,0.05), rgba(255,107,157,0.05));box-shadow:0 5px 20px rgba(0,0,0,0.05);">
                 <div class="card-body p-4 text-center">
                   <h5 style="color:#e75480;font-weight:600;margin-bottom:1rem;">Customer Satisfaction</h5>
                   <div class="satisfaction-stats d-flex justify-content-center gap-4">
                     <div class="stat-item">
                       <div class="stat-number" style="font-size:1.5rem;font-weight:700;color:#333;"><?php echo $total_reviews; ?></div>
                       <div class="stat-label" style="font-size:0.9rem;color:#666;">Total Reviews</div>
                     </div>
                     <div class="stat-divider" style="width:1px;background:rgba(231,84,128,0.2);"></div>
                     <div class="stat-item">
                       <div class="stat-number" style="font-size:1.5rem;font-weight:700;color:#333;"><?php echo $avg_rating; ?></div>
                       <div class="stat-label" style="font-size:0.9rem;color:#666;">Average Rating</div>
                     </div>
                     <div class="stat-divider" style="width:1px;background:rgba(231,84,128,0.2);"></div>
                     <div class="stat-item">
                       <div class="stat-number" style="font-size:1.5rem;font-weight:700;color:#333;"><?php echo round(($avg_rating/5)*100); ?>%</div>
                       <div class="stat-label" style="font-size:0.9rem;color:#666;">Satisfaction</div>
                     </div>
                   </div>
                 </div>
               </div>
             </div>
           <?php else: ?>
             <!-- Enhanced Empty State -->
             <div class="empty-reviews-state text-center py-5">
               <div class="empty-reviews-container" style="max-width:400px;margin:0 auto;">
                 <div class="empty-reviews-icon mb-4" style="width:100px;height:100px;background:linear-gradient(135deg, #f8f9fa, #e9ecef);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;box-shadow:0 5px 20px rgba(0,0,0,0.08);">
                   <span style="color:#ccc;font-size:3rem;line-height:1;">😔</span>
                 </div>
                 <h4 style="color:#666;font-weight:600;margin-bottom:1rem;">No reviews yet</h4>
                 <p style="color:#888;font-size:1rem;line-height:1.6;margin-bottom:2rem;">Be the first to share your experience and help other customers make informed decisions!</p>
                 <div class="empty-state-actions">
                   <button class="btn" style="background:linear-gradient(135deg, #e75480, #ff6b9d);color:#fff;font-weight:600;padding:0.8rem 2rem;border-radius:12px;border:none;font-size:1rem;transition:all 0.3s ease;box-shadow:0 4px 15px rgba(231,84,128,0.3);">
                     <i class="fas fa-pen me-2"></i>Write First Review
                   </button>
                 </div>
               </div>
             </div>
           <?php endif; ?>
         </div>
      </div>
    </div>
  </div>
</div>

<style>
/* Enhanced Star Rating Styles */
.rating-input input[type="radio"] {
    display: none;
}

.star-label {
    color: #e4e5e9;
    font-size: 2rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-shadow: 0 1px 3px rgba(0,0,0,0.1);
    margin-right: 0.3rem;
}

.star-label:hover,
.star-label:hover ~ .star-label,
.rating-input input[type="radio"]:checked ~ .star-label {
    color: #ffc107 !important;
    transform: scale(1.1);
    text-shadow: 0 2px 8px rgba(255,193,7,0.4);
}

 /* Review Form Enhancements */
 .review-form-container .card:hover {
     transform: translateY(-2px);
     box-shadow: 0 15px 40px rgba(0,0,0,0.12) !important;
 }

 /* Enhanced Review Card Styles */
 .review-card {
     position: relative;
     overflow: hidden;
 }

 .review-card:hover {
     transform: translateY(-5px) !important;
     box-shadow: 0 15px 35px rgba(0,0,0,0.15) !important;
 }

 .review-card::before {
     content: '';
     position: absolute;
     top: 0;
     left: 0;
     right: 0;
     height: 3px;
     background: linear-gradient(90deg, #e75480, #ff6b9d);
     transform: scaleX(0);
     transition: transform 0.3s ease;
 }

 .review-card:hover::before {
     transform: scaleX(1);
 }

 /* Quote icon animation */
 .quote-icon {
     transition: all 0.3s ease;
 }

 .review-card:hover .quote-icon {
     transform: scale(1.1);
     color: rgba(231,84,128,0.4) !important;
 }

 /* Review text styling */
 .review-text p {
     position: relative;
     z-index: 1;
 }

 /* Rating badge hover effect */
 .rating-badge {
     transition: all 0.3s ease;
 }

 .rating-badge:hover {
     transform: scale(1.05);
     box-shadow: 0 2px 8px rgba(255,193,7,0.3);
 }

 /* Helpful button hover effect */
 .review-actions .btn:hover {
     background: rgba(231,84,128,0.1) !important;
     border-color: #e75480 !important;
     transform: translateY(-1px);
 }

 /* Date badge styling */
 .date-badge {
     transition: all 0.3s ease;
 }

 .date-badge:hover {
     transform: scale(1.05);
     box-shadow: 0 2px 8px rgba(0,0,0,0.1);
 }

 /* Section header animations */
 .section-header {
     opacity: 0;
     animation: fadeInUp 0.8s ease forwards;
 }

 @keyframes fadeInUp {
     from {
         opacity: 0;
         transform: translateY(30px);
     }
     to {
         opacity: 1;
         transform: translateY(0);
     }
 }

 /* Reviews grid animations */
 .review-item {
     opacity: 0;
     animation: fadeInUp 0.6s ease forwards;
 }

 .review-item:nth-child(1) { animation-delay: 0.1s; }
 .review-item:nth-child(2) { animation-delay: 0.2s; }
 .review-item:nth-child(3) { animation-delay: 0.3s; }
 .review-item:nth-child(4) { animation-delay: 0.4s; }
 .review-item:nth-child(5) { animation-delay: 0.5s; }

 /* Satisfaction stats styling */
 .satisfaction-stats .stat-item {
     transition: all 0.3s ease;
 }

 .satisfaction-stats .stat-item:hover {
     transform: translateY(-2px);
 }

 .stat-number {
     transition: all 0.3s ease;
 }

 .satisfaction-stats .stat-item:hover .stat-number {
     color: #e75480 !important;
 }

 /* Empty state animations */
 .empty-reviews-state {
     opacity: 0;
     animation: fadeIn 1s ease forwards;
 }

 @keyframes fadeIn {
     from { opacity: 0; }
     to { opacity: 1; }
 }

 .empty-reviews-icon {
     transition: all 0.3s ease;
 }

 .empty-reviews-state:hover .empty-reviews-icon {
     transform: scale(1.1);
     box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
 }

/* Smooth transitions */
.card, .btn, .star-label {
    transition: all 0.3s ease;
}

/* Enhanced button hover effects */
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(231,84,128,0.4) !important;
}

/* Textarea focus effect */
textarea:focus {
    border-color: #e75480 !important;
    box-shadow: 0 0 0 0.2rem rgba(231,84,128,0.25) !important;
    outline: none;
}

/* Rating bar animation */
.rating-bar div {
    transition: width 1s ease-in-out;
}

 /* Product Details Container Enhancements */
 .product-details-container {
     position: relative;
     overflow: hidden;
 }

 .product-details-container .card {
     transition: all 0.4s ease;
 }

 .product-details-container .card:hover {
     transform: translateY(-5px);
     box-shadow: 0 25px 50px rgba(0,0,0,0.15) !important;
 }

 /* Product Image Enhancements */
 .product-image {
     transition: all 0.4s ease;
 }

 .product-image:hover {
     transform: scale(1.05);
     box-shadow: 0 15px 35px rgba(0,0,0,0.15) !important;
 }

 .image-badge {
     transition: all 0.3s ease;
 }

 .image-badge:hover {
     transform: scale(1.1);
     box-shadow: 0 6px 20px rgba(231,84,128,0.4) !important;
 }

 /* Category Badge Animation */
 .category-badge {
     transition: all 0.3s ease;
 }

 .category-badge:hover {
     transform: translateY(-2px);
     box-shadow: 0 4px 15px rgba(231,84,128,0.2);
 }

 /* Product Title Animation */
 .product-title {
     transition: all 0.3s ease;
 }

 .product-details-container:hover .product-title {
     transform: scale(1.02);
 }

 /* Description Container */
 .description-container {
     transition: all 0.3s ease;
 }

 .description-container:hover {
     transform: translateY(-2px);
     box-shadow: 0 5px 15px rgba(231,84,128,0.1);
 }

 /* Price Section Enhancements */
 .current-price span {
     transition: all 0.3s ease;
 }

 .price-section:hover .current-price span {
     transform: scale(1.05);
     text-shadow: 0 3px 6px rgba(231,84,128,0.2) !important;
 }

 .price-badge {
     transition: all 0.3s ease;
 }

 .price-badge:hover {
     transform: scale(1.05);
     box-shadow: 0 4px 15px rgba(40,167,69,0.3);
 }

 /* Quantity Input Enhancements */
 .quantity-input {
     transition: all 0.3s ease;
 }

 .quantity-input:focus {
     border-color: #e75480 !important;
     box-shadow: 0 0 0 0.2rem rgba(231,84,128,0.25) !important;
     outline: none;
 }

 .quantity-btn {
     transition: all 0.3s ease;
 }

 .quantity-btn:hover {
     transform: scale(1.2);
     color: #ff6b9d !important;
 }

 /* Add to Cart Button Enhancements */
 .add-to-cart-btn {
     transition: all 0.3s ease;
 }

 .add-to-cart-btn:hover {
     transform: translateY(-3px);
     box-shadow: 0 10px 25px rgba(231,84,128,0.4) !important;
     background: linear-gradient(135deg, #ff6b9d, #e75480) !important;
 }

 /* Additional Actions Buttons */
 .btn-outline {
     transition: all 0.3s ease;
 }

 .btn-outline:hover {
     background: rgba(231,84,128,0.1) !important;
     border-color: #e75480 !important;
     transform: translateY(-2px);
     box-shadow: 0 4px 15px rgba(231,84,128,0.2);
 }

 /* Login Prompt Enhancements */
 .login-prompt {
     transition: all 0.3s ease;
 }

 .login-prompt:hover {
     transform: translateY(-2px);
     box-shadow: 0 8px 25px rgba(231,84,128,0.1);
     border-color: rgba(231,84,128,0.5) !important;
 }

 .login-icon {
     transition: all 0.3s ease;
 }

 .login-prompt:hover .login-icon {
     transform: scale(1.1);
     box-shadow: 0 6px 20px rgba(231,84,128,0.3);
 }

 /* Responsive adjustments */
 @media (max-width: 768px) {
     .star-label {
         font-size: 1.5rem;
     }
     
     .reviews-header h2 {
         font-size: 2rem !important;
     }
     
     .product-title {
         font-size: 2rem !important;
     }
     
     .form-row {
         flex-direction: column !important;
         align-items: stretch !important;
     }
     
     .additional-actions {
         flex-direction: column !important;
         gap: 0.5rem !important;
     }
     
     .price-container {
         flex-direction: column !important;
         align-items: flex-start !important;
         gap: 0.5rem !important;
     }
 }
</style>

 <script>
 // Star rating interaction
 document.querySelectorAll('.rating-input input[type="radio"]').forEach(function(radio) {
     radio.addEventListener('change', function() {
         const rating = this.value;
         document.querySelectorAll('.rating-input label').forEach(function(label, index) {
             const starNumber = 5 - index;
             if (starNumber <= rating) {
                 label.style.color = '#ffc107';
             } else {
                 label.style.color = '#e4e5e9';
             }
         });
     });
 });

 // Quantity control function
 function changeQuantity(delta) {
     const quantityInput = document.getElementById('quantity');
     let currentValue = parseInt(quantityInput.value) || 1;
     let newValue = currentValue + delta;
     
     // Ensure minimum value of 1
     if (newValue < 1) {
         newValue = 1;
     }
     
     quantityInput.value = newValue;
     
     // Add visual feedback
     quantityInput.style.transform = 'scale(1.05)';
     setTimeout(() => {
         quantityInput.style.transform = 'scale(1)';
     }, 150);
 }

 // Enhanced hover effects for product details
 document.addEventListener('DOMContentLoaded', function() {
     // Add entrance animation to product details
     const productContainer = document.querySelector('.product-details-container');
     if (productContainer) {
         productContainer.style.opacity = '0';
         productContainer.style.transform = 'translateY(30px)';
         
         setTimeout(() => {
             productContainer.style.transition = 'all 0.8s ease';
             productContainer.style.opacity = '1';
             productContainer.style.transform = 'translateY(0)';
         }, 100);
     }
 });
 </script>

<?php require_once 'includes/footer.php'; ?>