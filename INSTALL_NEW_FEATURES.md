# Installation Guide: Product Reviews & Coupons Features

## 🎯 Features Added
1. **Product Reviews & Ratings** - Customers can rate and review products
2. **Coupons & Discounts** - Admin can create and manage discount coupons

## 📋 Installation Steps

### Step 1: Update Database
Run the SQL script to create new tables:

```sql
-- Copy and paste the contents of reviews_coupons_tables.sql into your database
-- You can do this through phpMyAdmin or your hosting control panel
```

### Step 2: Test the Features

#### Product Reviews & Ratings:
1. **Visit any product page** (e.g., `product.php?id=1`)
2. **Login as a customer**
3. **Scroll down to "Customer Reviews" section**
4. **Rate the product** (1-5 stars)
5. **Write a review** and submit
6. **View the review** displayed on the product page

#### Coupons & Discounts:
1. **Login as admin**
2. **Go to Admin Dashboard** → "Manage Coupons"
3. **Create a new coupon:**
   - Code: `SAVE20`
   - Type: Percentage
   - Value: 20
   - Min Order: 50
   - Valid Until: Set future date
4. **Test the coupon:**
   - Add items to cart (total > $50)
   - Go to checkout
   - Enter coupon code `SAVE20`
   - Apply coupon
   - See 20% discount applied

## 🔧 How to Use

### For Customers:

#### Writing Reviews:
- Visit any product page
- Login to your account
- Scroll to "Customer Reviews" section
- Click on stars to rate (1-5)
- Write your review
- Submit

#### Using Coupons:
- Add items to cart
- Go to checkout
- Enter coupon code in "Have a Coupon?" section
- Click "Apply"
- See discount applied to total

### For Admins:

#### Managing Coupons:
1. **Create Coupons:**
   - Go to Admin → Manage Coupons
   - Fill in coupon details
   - Set discount type (percentage or fixed amount)
   - Set usage limits and validity dates

2. **View Coupon Usage:**
   - See how many times each coupon was used
   - Check coupon status (Active, Expired, Used Up)

#### Managing Reviews:
- Reviews are automatically approved
- Reviews show on product pages
- Users can only review each product once

## 🎨 Features Overview

### Product Reviews & Ratings:
- ✅ 5-star rating system
- ✅ Text reviews
- ✅ Average rating display
- ✅ One review per user per product
- ✅ Review date and username display
- ✅ Interactive star rating interface

### Coupons & Discounts:
- ✅ Percentage and fixed amount discounts
- ✅ Minimum order amount requirements
- ✅ Usage limits
- ✅ Expiration dates
- ✅ One-time use per customer
- ✅ Real-time validation
- ✅ Automatic discount calculation

## 🐛 Troubleshooting

### Reviews Not Showing:
- Check if user is logged in
- Verify database tables were created
- Check for PHP errors

### Coupons Not Working:
- Verify coupon code is correct
- Check if coupon is still valid
- Ensure minimum order amount is met
- Check if user already used the coupon

### Database Errors:
- Run the SQL script again
- Check database connection
- Verify table structure

## 📊 Database Tables Created

1. **product_reviews** - Stores customer reviews
2. **coupons** - Stores coupon information
3. **coupon_usage** - Tracks coupon usage
4. **orders** - Updated to include coupon_id

## 🚀 Next Steps

After installation, you can:
1. **Create sample coupons** for testing
2. **Add sample reviews** to products
3. **Customize the styling** if needed
4. **Add more features** like review moderation

## 📞 Support

If you encounter any issues:
1. Check the troubleshooting section above
2. Verify all files were uploaded correctly
3. Check your server's error logs
4. Ensure your hosting supports PHP and MySQL

**Enjoy your new e-commerce features! 🎉** 