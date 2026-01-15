// Function to set an item in localStorage
export const setLocalStorageItem = (key, value) => {
    localStorage.setItem(key, JSON.stringify(value));
}

// Function to get an item from localStorage
export const getLocalStorageItem = (key) => {
    const item = localStorage.getItem(key);
    return item ? JSON.parse(item) : null;
}

// Function to delete an item from localStorage
export const deleteLocalStorageItem = (key) => {
    localStorage.removeItem(key);
}