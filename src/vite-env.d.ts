/// <reference types="vite/client" />

declare module 'alpinejs' {
  const Alpine: {
    data: (name: string, callback: () => any) => void;
    start: () => void;
    [key: string]: any;
  };
  export default Alpine;
}
