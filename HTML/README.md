# Grostore POS UI

A modern Point of Sale (POS) system UI built with Bootstrap 5, featuring a clean and intuitive design for grocery store management.

## 🚀 Features

### Login Page
- Clean and modern login interface
- Email and password authentication
- Password visibility toggle
- Remember me functionality
- Responsive design

### Dashboard (Main POS Interface)
- **Product Categories**: Browse products by categories (Vegetable, Coffee & Drinks, Milk & Dairy, Meat, etc.)
- **Product Grid**: Display of grocery products with images and pricing
- **Billing Section**: Real-time cart management with:
  - Add/remove items
  - Quantity adjustment
  - Automatic price calculation
  - Discount management
  - Order total display
- **Search Functionality**: Quick product search (Ctrl+/)
- **Dark Mode Toggle**: Switch between light and dark themes
- **Responsive Layout**: Works on desktop, tablet, and mobile devices

### Checkout Page
- **Multi-step Progress Indicator**: Visual checkout flow
- **Customer Information Form**: Collect customer details
- **Shipping Address**: Complete address form
- **Payment Methods**:
  - Credit Card
  - PayPal
  - Cash on Delivery
  - Bank Transfer
- **Order Summary**: Complete breakdown of:
  - Items in cart
  - Subtotal
  - Discounts
  - Shipping fee
  - Tax calculation
  - Final total
- **Promo Code Application**: Apply discount codes
- **Order Notes**: Add special instructions

## 📁 Project Structure

```
POS-UI/
│
├── index.html          # Entry point (redirects to login)
├── login.html          # Login page
├── dashboard.html      # Main POS interface
├── checkout.html       # Checkout page
├── styles.css          # Custom CSS styles
├── script.js           # JavaScript functionality
└── README.md           # Project documentation
```

## 🎨 Design Features

- **Green Color Scheme**: Professional grocery store theme
- **Bootstrap 5**: Latest Bootstrap framework for responsive design
- **Bootstrap Icons**: Beautiful icon set for UI elements
- **Custom Components**: Tailored category cards and product cards
- **Smooth Animations**: Hover effects and transitions
- **Mobile-First**: Fully responsive across all devices

## 🛠️ Technologies Used

- **HTML5**: Semantic markup
- **CSS3**: Custom styling with modern features
- **Bootstrap 5.3.0**: Framework for responsive design
- **Bootstrap Icons**: Icon library
- **JavaScript (ES6)**: Interactive functionality
- **LocalStorage**: Cart persistence

## 🚀 Getting Started

1. **Clone or download the project**
   ```
   Download all files to your local machine
   ```

2. **Open in browser**
   ```
   Simply open index.html or login.html in your web browser
   ```

3. **No server required**
   - This is a static website and runs entirely in the browser
   - No installation or build process needed

## 📱 Usage

### Starting the Application
1. Open `login.html` in your browser
2. Enter any email and password (demo mode)
3. Click "Sign In" to access the dashboard

### Using the Dashboard
1. **Browse Products**: Click on category cards to filter products
2. **Add to Cart**: Click on product cards to add items to cart
3. **Manage Cart**: Use +/- buttons to adjust quantities
4. **Search Products**: Use the search bar or press Ctrl+/
5. **Place Order**: Click "Place Order" to proceed to checkout

### Checkout Process
1. Fill in customer information
2. Add shipping address
3. Select payment method
4. Review order summary
5. Click "Place Order" to complete

## ⌨️ Keyboard Shortcuts

- `Ctrl + /`: Focus on search bar (Dashboard)

## 🎯 Key Features Implemented

✅ User-friendly login interface  
✅ Product categorization and filtering  
✅ Real-time cart management  
✅ Automatic price calculations  
✅ Discount and coupon system  
✅ Multiple payment options  
✅ Responsive design for all devices  
✅ Dark mode toggle  
✅ Form validation  
✅ Local storage for cart persistence  
✅ Smooth animations and transitions  

## 🔧 Customization

### Change Colors
Edit the CSS variables in `styles.css`:
```css
:root {
    --primary-green: #5cb85c;
    --success-green: #28a745;
    --warning-orange: #ff8c00;
    --danger-red: #dc3545;
}
```

### Add Products
Edit the products array in `script.js`:
```javascript
let products = [
    { id: 1, name: "Product Name", price: 10.00, oldPrice: 12.00, image: "🛒" },
    // Add more products...
];
```

### Modify Categories
Update the category cards in `dashboard.html`

## 📊 Browser Compatibility

- ✅ Chrome (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Edge (latest)
- ✅ Mobile browsers

## 🎨 Color Palette

- **Primary Green**: #5cb85c (Main theme color)
- **Success Green**: #28a745 (Buttons, active states)
- **Warning Orange**: #ff8c00 (Alert actions)
- **Danger Red**: #dc3545 (Delete, errors)
- **Light Gray**: #f8f9fa (Backgrounds)

## 📝 Future Enhancements

- [ ] Backend integration
- [ ] Real authentication system
- [ ] Product inventory management
- [ ] Sales reports and analytics
- [ ] Print receipt functionality
- [ ] Barcode scanning
- [ ] Multi-language support
- [ ] Customer loyalty program

## 🤝 Contributing

Feel free to fork this project and customize it for your needs!

## 📄 License

This project is open source and available for personal and commercial use.

## 👨‍💻 Developer

Created with ❤️ for modern grocery store management

## 📧 Support

For any questions or issues, please create an issue in the project repository.

---

**Note**: This is a front-end demo. For production use, integrate with a proper backend API for authentication, product management, and order processing.

## 🎉 Enjoy using Grostore POS UI!
