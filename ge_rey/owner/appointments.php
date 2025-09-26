<style>
    :root {
        --accent-yellow: #c82333;
        --bg-dark: #1a1a1a;
        --bg-darker: #141414;
        --text-light: #ffffff;
        --text-gray: #cccccc;
    }

    .appointments-container {
        padding: 2rem;
        background-color: var(--bg-dark);
        color: var(--text-light);
    }
    .appointments-header {
        background-color: var(--bg-darker);
        color: var(--text-light);
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        border: 1px solid #333;
    }
    .appointment-card {
        background-color: var(--bg-darker);
        color: var(--text-light);
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        border: 1px solid #333;
    }
    .appointment-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 8px rgba(105, 0, 4, 0.2);
    }
    .appointment-status {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 500;
    }
    .status-pending {
        background-color: #332b00;
        color: var(--accent-yellow);
    }
    .status-confirmed {
        background-color: #003300;
        color: #4dff4d;
    }
    .status-completed {
        background-color: #000033;
        color: #4d4dff;
    }
    .status-cancelled {
        background-color: #330000;
        color: #ff4d4d;
    }
    .btn-primary {
        background-color: var(--accent-yellow);
        border-color: var(--accent-yellow);
        color: var(--bg-darker);
    }
    .btn-primary:hover {
        background-color: #e6c200;
        border-color: #e6c200;
    }
    .btn-outline-primary {
        color: var(--accent-yellow);
        border-color: var(--accent-yellow);
    }
    .btn-outline-primary:hover {
        background-color: var(--accent-yellow);
        border-color: var(--accent-yellow);
        color: var(--bg-darker);
    }
    .filter-section {
        background-color: var(--bg-darker);
        color: var(--text-light);
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        border: 1px solid #333;
    }
    .form-control {
        background-color: var(--bg-dark);
        border-color: #333;
        color: var(--text-light);
    }
    .form-control:focus {
        background-color: var(--bg-dark);
        border-color: var(--accent-yellow);
        color: var(--text-light);
        box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
    }
</style> 