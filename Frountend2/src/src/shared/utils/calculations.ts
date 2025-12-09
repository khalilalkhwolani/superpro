// ============================================
// BUSINESS CALCULATIONS
// ============================================

/**
 * Calculate item total (price * quantity)
 */
export const calculateItemTotal = (
  price: number,
  quantity: number
): number => {
  return price * quantity;
};

/**
 * Calculate discount amount
 */
export const calculateDiscount = (
  amount: number,
  discountRate: number,
  isPercentage: boolean = true
): number => {
  if (isPercentage) {
    return (amount * discountRate) / 100;
  }
  return discountRate;
};

/**
 * Calculate tax amount
 */
export const calculateTax = (
  amount: number,
  taxRate: number
): number => {
  return (amount * taxRate) / 100;
};

/**
 * Calculate subtotal (before tax and discount)
 */
export const calculateSubtotal = (
  items: { price: number; quantity: number }[]
): number => {
  return items.reduce((sum, item) => {
    return sum + calculateItemTotal(item.price, item.quantity);
  }, 0);
};

/**
 * Calculate total with tax and discount
 */
export const calculateTotal = (
  subtotal: number,
  discount: number,
  tax: number
): number => {
  return subtotal - discount + tax;
};

/**
 * Calculate profit
 */
export const calculateProfit = (
  sellingPrice: number,
  costPrice: number,
  quantity: number = 1
): number => {
  return (sellingPrice - costPrice) * quantity;
};

/**
 * Calculate profit margin (percentage)
 */
export const calculateProfitMargin = (
  sellingPrice: number,
  costPrice: number
): number => {
  if (sellingPrice === 0) return 0;
  return ((sellingPrice - costPrice) / sellingPrice) * 100;
};

/**
 * Calculate markup (percentage)
 */
export const calculateMarkup = (
  sellingPrice: number,
  costPrice: number
): number => {
  if (costPrice === 0) return 0;
  return ((sellingPrice - costPrice) / costPrice) * 100;
};

/**
 * Calculate selling price from cost and markup
 */
export const calculateSellingPriceFromMarkup = (
  costPrice: number,
  markupPercentage: number
): number => {
  return costPrice * (1 + markupPercentage / 100);
};

/**
 * Calculate selling price from cost and margin
 */
export const calculateSellingPriceFromMargin = (
  costPrice: number,
  marginPercentage: number
): number => {
  return costPrice / (1 - marginPercentage / 100);
};

/**
 * Calculate weighted average cost
 */
export const calculateWeightedAverageCost = (
  items: { quantity: number; cost: number }[]
): number => {
  const totalQuantity = items.reduce((sum, item) => sum + item.quantity, 0);
  const totalCost = items.reduce(
    (sum, item) => sum + item.quantity * item.cost,
    0
  );
  
  if (totalQuantity === 0) return 0;
  return totalCost / totalQuantity;
};

/**
 * Calculate inventory turnover ratio
 */
export const calculateInventoryTurnover = (
  costOfGoodsSold: number,
  averageInventory: number
): number => {
  if (averageInventory === 0) return 0;
  return costOfGoodsSold / averageInventory;
};

/**
 * Calculate days inventory outstanding
 */
export const calculateDaysInventoryOutstanding = (
  averageInventory: number,
  costOfGoodsSold: number,
  days: number = 365
): number => {
  if (costOfGoodsSold === 0) return 0;
  return (averageInventory / costOfGoodsSold) * days;
};

/**
 * Calculate break-even quantity
 */
export const calculateBreakEvenQuantity = (
  fixedCosts: number,
  sellingPricePerUnit: number,
  variableCostPerUnit: number
): number => {
  const contributionMargin = sellingPricePerUnit - variableCostPerUnit;
  if (contributionMargin === 0) return 0;
  return fixedCosts / contributionMargin;
};

/**
 * Calculate ROI (Return on Investment)
 */
export const calculateROI = (
  gain: number,
  cost: number
): number => {
  if (cost === 0) return 0;
  return (gain / cost) * 100;
};

/**
 * Round to 2 decimal places (for money)
 */
export const roundMoney = (amount: number): number => {
  return Math.round(amount * 100) / 100;
};

/**
 * Calculate payment installments
 */
export const calculateInstallments = (
  totalAmount: number,
  numberOfInstallments: number
): number[] => {
  const baseAmount = Math.floor((totalAmount / numberOfInstallments) * 100) / 100;
  const remainder = roundMoney(totalAmount - baseAmount * numberOfInstallments);
  
  const installments = Array(numberOfInstallments).fill(baseAmount);
  
  // Add remainder to first installment
  if (remainder > 0) {
    installments[0] = roundMoney(installments[0] + remainder);
  }
  
  return installments;
};
