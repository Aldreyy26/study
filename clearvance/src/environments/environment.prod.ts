export const environment = {
  production: true,
  apiUrl: 'https://api.clearvance.com',
  apiVersion: 'v1',

  // Blockchain configuration
  blockchain: {
    enabled: true,
    network: 'mainnet',
    contractAddress: '0x0000000000000000000000000000000000000000', // Replace with actual contract address
    rpcUrl: 'https://polygon-rpc.com', // Polygon mainnet
    chainId: 137
  },

  // Notification settings
  notifications: {
    enabled: true,
    pollingInterval: 60000, // 60 seconds
    enableBrowserNotifications: true
  },

  // Feature flags
  features: {
    blockchain: true,
    realTimeNotifications: true,
    fileUpload: true,
    analytics: true
  },

  // App configuration
  app: {
    name: 'Clearvance',
    version: '1.0.0',
    description: 'Student Clearance Management System'
  }
};
