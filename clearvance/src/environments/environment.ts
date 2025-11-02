export const environment = {
  production: false,
  apiUrl: 'http://localhost/clearvance-api',
  apiVersion: 'v1',

  // Blockchain configuration (for future integration)
  blockchain: {
    enabled: false,
    network: 'testnet',
    contractAddress: '0x742d35Cc6634C0532925a3b844Bc9e7595f0bEb',
    rpcUrl: 'https://rpc-mumbai.maticvigil.com', // Polygon Mumbai testnet
    chainId: 80001
  },

  // Notification settings
  notifications: {
    enabled: true,
    pollingInterval: 30000, // 30 seconds
    enableBrowserNotifications: true
  },

  // Feature flags
  features: {
    blockchain: false,
    realTimeNotifications: true,
    fileUpload: true,
    analytics: false
  },

  // App configuration
  app: {
    name: 'Clearvance',
    version: '1.0.0',
    description: 'Student Clearance Management System'
  }
};
