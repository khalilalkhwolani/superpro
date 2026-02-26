import { Route } from 'react-router-dom';
import { useNavigate } from 'react-router-dom';
import { ProductList, ProductDetails, Categories, Units } from '@/features/products';

// Wrapper component for ProductDetails
function ProductDetailsWrapper() {
    const navigate = useNavigate();
    return <ProductDetails onBack={() => navigate('/products')} />;
}

/**
 * Products Domain Routes
 * - المنتجات (Products)
 * - فئات المنتجات (Categories)
 * - وحدات القياس (Units)
 */

export const productsRoutes = (
    <>
        <Route path="/products" element={<ProductList />} />
        <Route path="/products/:id" element={<ProductDetailsWrapper />} />
        <Route path="/categories" element={<Categories />} />
        <Route path="/units" element={<Units />} />
    </>
);

export default productsRoutes;

