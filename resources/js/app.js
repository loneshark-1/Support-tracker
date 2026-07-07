//
import * as bootstrap from 'bootstrap';

// Initialize all Bootstrap components
document.addEventListener('DOMContentLoaded', () => {
    // Enable all Bootstrap tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map((tooltipTriggerEl) => new bootstrap.Tooltip(tooltipTriggerEl));
    
    // Enable all Bootstrap modals
    const modalList = [].slice.call(document.querySelectorAll('.modal'));
    modalList.map((modal) => new bootstrap.Modal(modal));
});