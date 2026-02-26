  import { create } from 'zustand';
import { devtools, persist } from 'zustand/middleware';
import { immer } from 'zustand/middleware/immer';
import type { Product } from '@/shared/types/models.types';
import { calculateItemTotal, calculateTax, roundMoney } from '@/shared/utils/calculations';

// ============================================
// TYPES
// ============================================
export interface CartItem {
  id: string;
  productId: string | number;
  name: string;
  sku: string;
  price: number;
  quantity: number;
  discount: number;
  taxRate: number;
  tax: number;
  total: number;
}

interface CartState {
  // State
  items: CartItem[];
  customerId: string | number | null;
  paymentMethod: 'cash' | 'card' | 'credit';
  cartDiscount: number;

  // Computed
  subtotal: number;
  totalTax: number;
  totalDiscount: number;
  grandTotal: number;

  // Actions
  addItem: (product: Product, quantity?: number) => void;
  removeItem: (productId: string | number) => void;
  updateQuantity: (productId: string | number, quantity: number) => void;
  updateItemDiscount: (productId: string | number, discount: number) => void;
  setCustomer: (customerId: string | number | null) => void;
  setPaymentMethod: (method: 'cash' | 'card' | 'credit') => void;
  setCartDiscount: (discount: number) => void;
  clearCart: () => void;

  // Calculations
  calculateTotals: () => void;
}

// ============================================
// CART STORE
// ============================================
export const useCartStore = create<CartState>()(
  devtools(
    persist(
      immer((set, get) => ({
        // ============================================
        // INITIAL STATE
        // ============================================
        items: [],
        customerId: null,
        paymentMethod: 'cash',
        cartDiscount: 0,
        subtotal: 0,
        totalTax: 0,
        totalDiscount: 0,
        grandTotal: 0,

        // ============================================
        // ACTIONS
        // ============================================

        addItem: (product, quantity = 1) => {
          set((state) => {
            const existingItem = state.items.find(
              (item) => item.productId === product.id
            );

            if (existingItem) {
              // Update quantity if item exists
              existingItem.quantity += quantity;
              existingItem.total = calculateItemTotal(
                existingItem.price,
                existingItem.quantity
              );
            } else {
              // Add new item
              const itemTotal = calculateItemTotal(product.selling_price, quantity);
              const tax = calculateTax(itemTotal, product.tax_rate);

              state.items.push({
                id: `${Date.now()}-${product.id}`,
                productId: product.id,
                name: product.name_ar || product.name,
                sku: product.sku,
                price: product.selling_price,
                quantity,
                discount: 0,
                taxRate: product.tax_rate,
                tax: roundMoney(tax),
                total: roundMoney(itemTotal),
              });
            }

            get().calculateTotals();
          });
        },

        removeItem: (productId) => {
          set((state) => {
            state.items = state.items.filter((item) => item.productId !== productId);
            get().calculateTotals();
          });
        },

        updateQuantity: (productId, quantity) => {
          set((state) => {
            const item = state.items.find((item) => item.productId === productId);
            if (item && quantity > 0) {
              item.quantity = quantity;
              const itemTotal = calculateItemTotal(item.price, quantity);
              item.total = roundMoney(itemTotal - item.discount);
              item.tax = roundMoney(calculateTax(item.total, item.taxRate));
              get().calculateTotals();
            }
          });
        },

        updateItemDiscount: (productId, discount) => {
          set((state) => {
            const item = state.items.find((item) => item.productId === productId);
            if (item) {
              item.discount = discount;
              const itemTotal = calculateItemTotal(item.price, item.quantity);
              item.total = roundMoney(itemTotal - discount);
              item.tax = roundMoney(calculateTax(item.total, item.taxRate));
              get().calculateTotals();
            }
          });
        },

        setCustomer: (customerId) => {
          set({ customerId });
        },

        setPaymentMethod: (method) => {
          set({ paymentMethod: method });
        },

        setCartDiscount: (discount) => {
          set({ cartDiscount: discount });
          get().calculateTotals();
        },

        clearCart: () => {
          set({
            items: [],
            customerId: null,
            paymentMethod: 'cash',
            cartDiscount: 0,
            subtotal: 0,
            totalTax: 0,
            totalDiscount: 0,
            grandTotal: 0,
          });
        },

        // ============================================
        // CALCULATIONS
        // ============================================
        calculateTotals: () => {
          set((state) => {
            const subtotal = state.items.reduce(
              (sum, item) => sum + calculateItemTotal(item.price, item.quantity),
              0
            );

            const itemDiscounts = state.items.reduce(
              (sum, item) => sum + item.discount,
              0
            );

            const totalDiscount = itemDiscounts + state.cartDiscount;

            const totalTax = state.items.reduce((sum, item) => sum + item.tax, 0);

            const grandTotal = subtotal - totalDiscount + totalTax;

            state.subtotal = roundMoney(subtotal);
            state.totalDiscount = roundMoney(totalDiscount);
            state.totalTax = roundMoney(totalTax);
            state.grandTotal = roundMoney(grandTotal);
          });
        },
      })),
      {
        name: 'cart-storage',
        partialize: (state) => ({
          items: state.items,
          customerId: state.customerId,
          cartDiscount: state.cartDiscount,
        }),
      }
    ),
    { name: 'CartStore' }
  )
);
