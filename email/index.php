<?php
ob_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../dashboard/mobile_header.php';

// Benutzer-Session prüfen
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'user';

ob_clean();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Callioo - E-Mail System</title>

    <!-- React Dependencies -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/react/17.0.2/umd/react.production.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/17.0.2/umd/react-dom.production.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/babel-standalone/6.26.0/babel.min.js"></script>

    <style>
    /* ===== FONT FACES ===== */
    @font-face {
        font-family: 'Inter';
        font-style: normal;
        font-weight: 400;
        font-display: swap;
        src: local('Inter'), local('Inter-Regular'), url('../assets/fonts/inter/Inter_28pt-Regular.ttf') format('truetype');
    }

    @font-face {
        font-family: 'Inter';
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: local('Inter Medium'), url('../assets/fonts/inter/Inter_28pt-Medium.ttf') format('truetype');
    }

    @font-face {
        font-family: 'Inter';
        font-style: normal;
        font-weight: 600;
        font-display: swap;
        src: local('Inter SemiBold'), url('../assets/fonts/inter/Inter_28pt-SemiBold.ttf') format('truetype');
    }

    @font-face {
        font-family: 'Inter';
        font-style: normal;
        font-weight: 700;
        font-display: swap;
        src: local('Inter Bold'), url('../assets/fonts/inter/Inter_28pt-Bold.ttf') format('truetype');
    }

    /* ===== CSS VARIABLES ===== */
    :root {
        /* Modern Colors */
        --primary: #007AFF;
        --primary-hover: #0051D5;
        --primary-light: #E5F1FF;
        --success: #00C851;
        --warning: #FF9500;
        --danger: #FF3B30;

        /* Grays */
        --gray-50: #FAFAFA;
        --gray-100: #F5F5F7;
        --gray-200: #E5E5EA;
        --gray-300: #D1D1D6;
        --gray-400: #8E8E93;
        --gray-500: #636366;
        --gray-600: #48484A;
        --gray-700: #3A3A3C;
        --gray-800: #2C2C2E;
        --gray-900: #1C1C1E;

        /* Shadows */
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
        --shadow: 0 4px 12px rgba(0,0,0,0.1);
        --shadow-lg: 0 12px 32px rgba(0,0,0,0.12);
        --shadow-xl: 0 24px 48px rgba(0,0,0,0.16);

        /* Spacing */
        --space-xs: 0.25rem;
        --space-sm: 0.5rem;
        --space-md: 1rem;
        --space-lg: 1.5rem;
        --space-xl: 2rem;
        --space-2xl: 3rem;

        /* Border Radius */
        --radius-sm: 6px;
        --radius: 12px;
        --radius-lg: 16px;
        --radius-xl: 20px;
        --radius-full: 9999px;

        /* Transitions */
        --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
        background: linear-gradient(135deg, #F7F8FA 0%, #FFFFFF 100%);
        color: var(--gray-900);
        line-height: 1.6;
        font-size: 15px;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* ===== IMPROVED SCROLLBAR ===== */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    ::-webkit-scrollbar-track {
        background: transparent;
    }

    ::-webkit-scrollbar-thumb {
        background: var(--gray-300);
        border-radius: var(--radius-full);
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--gray-400);
    }

    /* ===== LAYOUT ===== */
    .app {
        padding: var(--space-xl);
        max-width: 1400px;
        margin: 0 auto;
        min-height: 100vh;
    }

    .header {
        margin-bottom: var(--space-2xl);
    }

    .header-title {
        font-size: 32px;
        font-weight: 700;
        color: var(--gray-900);
        margin-bottom: var(--space-xs);
    }

    .header-subtitle {
        font-size: 16px;
        color: var(--gray-600);
    }

    /* ===== EMAIL LAYOUT ===== */
    .email-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: var(--space-lg);
        min-height: 600px;
    }

    /* ===== SIDEBAR ===== */
    .email-sidebar {
        background: white;
        border-radius: var(--radius-xl);
        padding: var(--space-xl);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
    }

    .compose-btn {
        width: 100%;
        padding: var(--space-lg);
        background: var(--primary);
        color: white;
        border: none;
        border-radius: var(--radius-lg);
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        margin-bottom: var(--space-xl);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: var(--space-sm);
    }

    .compose-btn:hover {
        background: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: var(--shadow);
    }

    .sidebar-section {
        margin-bottom: var(--space-xl);
    }

    .section-title {
        font-size: 12px;
        font-weight: 600;
        color: var(--gray-500);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: var(--space-md);
    }

    .folder-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: var(--space-md);
        border-radius: var(--radius);
        cursor: pointer;
        transition: var(--transition);
        margin-bottom: var(--space-xs);
        color: var(--gray-700);
    }

    .folder-item:hover {
        background: var(--gray-100);
    }

    .folder-item.active {
        background: var(--primary);
        color: white;
    }

    .folder-badge {
        background: var(--gray-200);
        color: var(--gray-700);
        font-size: 11px;
        padding: 2px 8px;
        border-radius: var(--radius-full);
        font-weight: 600;
    }

    .folder-item.active .folder-badge {
        background: rgba(255, 255, 255, 0.3);
        color: white;
    }

    /* ===== EMAIL MAIN ===== */
    .email-main {
        background: white;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--gray-200);
        display: flex;
        flex-direction: column;
        min-height: 600px;
    }

    .email-main-header {
        padding: var(--space-xl);
        border-bottom: 1px solid var(--gray-200);
        background: var(--gray-50);
    }

    .email-main-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: var(--space-md);
    }

    .email-actions {
        display: flex;
        gap: var(--space-sm);
        flex-wrap: wrap;
    }

    .email-list {
        flex: 1;
        overflow-y: auto;
        padding: var(--space-lg);
    }

    .email-item {
        display: flex;
        align-items: center;
        gap: var(--space-md);
        padding: var(--space-lg);
        border: 1px solid var(--gray-200);
        border-radius: var(--radius-lg);
        margin-bottom: var(--space-md);
        cursor: pointer;
        transition: var(--transition);
    }

    .email-item:hover {
        box-shadow: var(--shadow);
        transform: translateY(-1px);
        border-color: var(--primary);
    }

    .email-item.unread {
        background: var(--primary-light);
        border-color: var(--primary);
        font-weight: 500;
    }

    /* ===== BUTTONS ===== */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: var(--space-sm);
        padding: var(--space-md) var(--space-lg);
        border: none;
        border-radius: var(--radius);
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        font-family: inherit;
    }

    .btn-sm {
        padding: var(--space-sm) var(--space-md);
        font-size: 13px;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: var(--primary-hover);
        box-shadow: var(--shadow);
    }

    .btn-outline {
        background: transparent;
        color: var(--gray-700);
        border: 1px solid var(--gray-300);
    }

    .btn-outline:hover {
        background: var(--gray-50);
        border-color: var(--gray-400);
    }

    .btn-danger {
        background: var(--danger);
        color: white;
    }

    .btn-danger:hover {
        background: #E6342A;
    }

    /* ===== IMPROVED MODAL SYSTEM ===== */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: var(--transition);
        padding: var(--space-xl);
    }

    .modal-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .modal {
        background: white;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-xl);
        max-width: 700px;
        width: 100%;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        transform: scale(0.9);
        transition: var(--transition);
    }

    .modal-overlay.show .modal {
        transform: scale(1);
    }

    .modal-header {
        padding: var(--space-xl);
        border-bottom: 1px solid var(--gray-200);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(135deg, var(--gray-50) 0%, white 100%);
        flex-shrink: 0;
    }

    .modal-header h3 {
        font-size: 20px;
        font-weight: 600;
        color: var(--gray-900);
        display: flex;
        align-items: center;
        gap: var(--space-sm);
    }

    .modal-close {
        width: 36px;
        height: 36px;
        border: none;
        background: var(--gray-100);
        color: var(--gray-600);
        font-size: 20px;
        cursor: pointer;
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }

    .modal-close:hover {
        background: var(--danger);
        color: white;
        transform: rotate(90deg);
    }

    .modal-body {
        padding: var(--space-xl);
        flex: 1;
        overflow-y: auto;
    }

    .modal-footer {
        padding: var(--space-xl);
        border-top: 1px solid var(--gray-200);
        display: flex;
        gap: var(--space-md);
        justify-content: flex-end;
        background: var(--gray-50);
        flex-shrink: 0;
    }

    /* ===== IMPROVED FORM ELEMENTS ===== */
    .form-group {
        margin-bottom: var(--space-lg);
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: var(--space-sm);
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        padding: var(--space-md);
        border: 2px solid var(--gray-200);
        border-radius: var(--radius);
        font-size: 15px;
        font-family: inherit;
        color: var(--gray-900);
        background: white;
        transition: var(--transition);
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px var(--primary-light);
    }

    .form-textarea {
        resize: vertical;
        min-height: 200px;
        line-height: 1.6;
    }

    /* ===== VARIABLE BUTTONS ===== */
    .variable-section {
        margin-bottom: var(--space-lg);
        padding: var(--space-md);
        background: var(--gray-50);
        border-radius: var(--radius);
        border: 1px solid var(--gray-200);
    }

    .variable-label {
        font-size: 13px;
        font-weight: 600;
        color: var(--gray-700);
        margin-bottom: var(--space-sm);
        display: block;
    }

    .variable-grid {
        display: flex;
        flex-wrap: wrap;
        gap: var(--space-xs);
    }

    .variable-btn {
        padding: var(--space-xs) var(--space-md);
        background: white;
        color: var(--primary);
        border: 1px solid var(--primary);
        border-radius: var(--radius);
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: var(--transition);
    }

    .variable-btn:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }

    /* ===== TOAST NOTIFICATIONS ===== */
    .toast-container {
        position: fixed;
        top: var(--space-xl);
        right: var(--space-xl);
        z-index: 1100;
        display: flex;
        flex-direction: column;
        gap: var(--space-sm);
        max-width: 420px;
    }

    .toast {
        background: white;
        border: 1px solid var(--gray-200);
        border-left: 4px solid var(--primary);
        border-radius: var(--radius-lg);
        padding: var(--space-lg);
        box-shadow: var(--shadow-lg);
        transform: translateX(120%);
        transition: var(--transition);
        display: flex;
        align-items: flex-start;
        gap: var(--space-md);
    }

    .toast.show {
        transform: translateX(0);
    }

    .toast.success {
        border-left-color: var(--success);
    }

    .toast.error {
        border-left-color: var(--danger);
    }

    .toast.warning {
        border-left-color: var(--warning);
    }

    .toast-icon {
        font-size: 20px;
        flex-shrink: 0;
    }

    .toast-content {
        flex: 1;
    }

    .toast-title {
        font-weight: 600;
        color: var(--gray-900);
        margin-bottom: var(--space-xs);
    }

    .toast-message {
        font-size: 14px;
        color: var(--gray-600);
    }

    .toast-close {
        background: none;
        border: none;
        color: var(--gray-400);
        cursor: pointer;
        font-size: 20px;
        padding: 0;
        transition: var(--transition);
    }

    .toast-close:hover {
        color: var(--gray-700);
    }

    /* ===== LOADING & EMPTY STATES ===== */
    .loading {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: var(--space-2xl);
        flex-direction: column;
        gap: var(--space-md);
    }

    .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid var(--gray-200);
        border-top-color: var(--primary);
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .empty-state {
        text-align: center;
        padding: var(--space-2xl);
    }

    .empty-state-icon {
        font-size: 48px;
        margin-bottom: var(--space-lg);
        opacity: 0.4;
    }

    .empty-state-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: var(--space-sm);
        color: var(--gray-700);
    }

    .empty-state-text {
        font-size: 14px;
        color: var(--gray-500);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .email-layout {
            grid-template-columns: 1fr;
        }

        .modal {
            max-width: 100%;
            margin: var(--space-md);
        }

        .toast-container {
            left: var(--space-md);
            right: var(--space-md);
            max-width: none;
        }
    }

    /* ===== HELPER CLASSES ===== */
    .hidden {
        display: none !important;
    }

    .text-primary {
        color: var(--primary);
    }

    .text-success {
        color: var(--success);
    }

    .text-danger {
        color: var(--danger);
    }

    .text-muted {
        color: var(--gray-500);
    }
    </style>
</head>
<body>
    <!-- Toast Container -->
    <div id="toast-container" class="toast-container"></div>

    <!-- Email App -->
    <div id="email-app"></div>

    <!-- REACT EMAIL APP WITH BACKEND INTEGRATION -->
    <script type="text/babel">
        const { useState, useEffect, useRef } = React;

        // ===== API CONFIGURATION =====
        const API_URL = '/csvmanager/api/email_system.php';

        // ===== API HELPER FUNCTIONS =====
        const callAPI = async (action, data = {}) => {
            try {
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action,
                        ...data
                    })
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();
                return result;
            } catch (error) {
                console.error(`API Error (${action}):`, error);
                return {
                    success: false,
                    error: error.message || 'Network error'
                };
            }
        };

        // ===== TOAST NOTIFICATION SYSTEM =====
        const showToast = (message, type = 'info', title = null) => {
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;

            const icons = {
                success: '✅',
                error: '❌',
                warning: '⚠️',
                info: 'ℹ️'
            };

            const titles = {
                success: 'Erfolg',
                error: 'Fehler',
                warning: 'Warnung',
                info: 'Info'
            };

            toast.innerHTML = `
                <div class="toast-icon">${icons[type] || icons.info}</div>
                <div class="toast-content">
                    <div class="toast-title">${title || titles[type]}</div>
                    <div class="toast-message">${message}</div>
                </div>
                <button class="toast-close">×</button>
            `;

            const container = document.getElementById('toast-container');
            container.appendChild(toast);

            setTimeout(() => toast.classList.add('show'), 100);

            const closeBtn = toast.querySelector('.toast-close');
            const closeToast = () => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            };

            closeBtn.addEventListener('click', closeToast);
            setTimeout(closeToast, 5000);
        };

        // ===== MAIN EMAIL APP COMPONENT =====
        const EmailApp = () => {
            // State
            const [currentView, setCurrentView] = useState('inbox');
            const [emails, setEmails] = useState([]);
            const [loading, setLoading] = useState(false);
            const [selectedEmail, setSelectedEmail] = useState(null);
            const [showComposerModal, setShowComposerModal] = useState(false);
            const [templates, setTemplates] = useState([]);
            const [signatures, setSignatures] = useState([]);
            const [folderCounts, setFolderCounts] = useState({});

            // Composer State
            const [composerData, setComposerData] = useState({
                to_email: '',
                subject: '',
                body_text: '',
                template: '',
                signature: ''
            });

            // Load initial data
            useEffect(() => {
                loadEmails();
                loadTemplates();
                loadSignatures();
                loadFolderCounts();
            }, [currentView]);

            // ===== API CALLS =====
            const loadEmails = async () => {
                setLoading(true);
                const result = await callAPI('get_emails', {
                    folder: currentView,
                    page: 1,
                    limit: 50
                });

                if (result.success) {
                    setEmails(result.emails || []);
                } else {
                    showToast(result.error || 'Fehler beim Laden der E-Mails', 'error');
                }
                setLoading(false);
            };

            const loadTemplates = async () => {
                const result = await callAPI('get_email_templates');
                if (result.success) {
                    setTemplates(result.templates || []);
                }
            };

            const loadSignatures = async () => {
                const result = await callAPI('get_email_signatures');
                if (result.success) {
                    setSignatures(result.signatures || []);
                }
            };

            const loadFolderCounts = async () => {
                const result = await callAPI('get_folder_counts');
                if (result.success) {
                    setFolderCounts(result.counts || {});
                }
            };

            const sendEmail = async () => {
                if (!composerData.to_email || !composerData.subject || !composerData.body_text) {
                    showToast('Bitte füllen Sie alle Pflichtfelder aus', 'warning');
                    return;
                }

                setLoading(true);
                const result = await callAPI('send_email', composerData);

                if (result.success) {
                    showToast('E-Mail erfolgreich versendet!', 'success');
                    setShowComposerModal(false);
                    setComposerData({
                        to_email: '',
                        subject: '',
                        body_text: '',
                        template: '',
                        signature: ''
                    });
                    loadEmails();
                    loadFolderCounts();
                } else {
                    showToast(result.error || 'Fehler beim Senden', 'error');
                }
                setLoading(false);
            };

            const syncEmails = async () => {
                setLoading(true);
                showToast('E-Mails werden synchronisiert...', 'info');

                const result = await callAPI('sync_emails');

                if (result.success) {
                    showToast(`${result.synced_count} neue E-Mails synchronisiert`, 'success');
                    loadEmails();
                    loadFolderCounts();
                } else {
                    showToast(result.error || 'Fehler beim Synchronisieren', 'error');
                }
                setLoading(false);
            };

            const insertVariable = (variable) => {
                setComposerData({
                    ...composerData,
                    body_text: composerData.body_text + `{${variable}}`
                });
            };

            const applyTemplate = (templateId) => {
                const template = templates.find(t => t.id === parseInt(templateId));
                if (template) {
                    setComposerData({
                        ...composerData,
                        subject: template.subject,
                        body_text: template.body_text,
                        template: templateId
                    });
                    showToast('Template angewendet', 'success');
                }
            };

            // ===== RENDER FUNCTIONS =====

            const renderSidebar = () => {
                const folders = [
                    { name: 'Posteingang', icon: '📧', count: folderCounts.inbox || 0, view: 'inbox' },
                    { name: 'Ungelesen', icon: '📬', count: folderCounts.unread || 0, view: 'unread' },
                    { name: 'Gesendet', icon: '📤', count: folderCounts.sent || 0, view: 'sent' },
                    { name: 'Entwürfe', icon: '📝', count: folderCounts.drafts || 0, view: 'drafts' },
                    { name: 'Archiv', icon: '📦', count: folderCounts.archive || 0, view: 'archive' }
                ];

                return (
                    <div className="email-sidebar">
                        <button
                            className="compose-btn"
                            onClick={() => setShowComposerModal(true)}
                        >
                            <span>✍️</span> Neue E-Mail
                        </button>

                        <div className="sidebar-section">
                            <div className="section-title">E-Mail Ordner</div>
                            {folders.map(folder => (
                                <div
                                    key={folder.view}
                                    className={`folder-item ${currentView === folder.view ? 'active' : ''}`}
                                    onClick={() => setCurrentView(folder.view)}
                                >
                                    <span>
                                        {folder.icon} {folder.name}
                                    </span>
                                    {folder.count > 0 && (
                                        <span className="folder-badge">{folder.count}</span>
                                    )}
                                </div>
                            ))}
                        </div>

                        <div className="sidebar-section">
                            <div className="section-title">Aktionen</div>
                            <button
                                className="btn btn-outline"
                                style={{width: '100%', marginBottom: 'var(--space-sm)'}}
                                onClick={syncEmails}
                                disabled={loading}
                            >
                                🔄 Synchronisieren
                            </button>
                        </div>
                    </div>
                );
            };

            const renderEmailList = () => {
                return (
                    <div className="email-main">
                        <div className="email-main-header">
                            <h2 className="email-main-title">
                                📧 {currentView === 'inbox' ? 'Posteingang' :
                                     currentView === 'sent' ? 'Gesendet' :
                                     currentView === 'drafts' ? 'Entwürfe' :
                                     currentView === 'unread' ? 'Ungelesen' : 'Archiv'}
                            </h2>
                        </div>

                        <div className="email-list">
                            {loading ? (
                                <div className="loading">
                                    <div className="spinner"></div>
                                    <div>E-Mails werden geladen...</div>
                                </div>
                            ) : emails.length === 0 ? (
                                <div className="empty-state">
                                    <div className="empty-state-icon">📭</div>
                                    <div className="empty-state-title">Keine E-Mails gefunden</div>
                                    <div className="empty-state-text">
                                        Ihr {currentView === 'inbox' ? 'Posteingang' : 'Ordner'} ist leer
                                    </div>
                                </div>
                            ) : (
                                emails.map(email => (
                                    <div
                                        key={email.id}
                                        className={`email-item ${!email.read_status ? 'unread' : ''}`}
                                        onClick={() => setSelectedEmail(email)}
                                    >
                                        <div style={{flex: '0 0 200px'}}>
                                            <strong>{email.from_name || email.from_email}</strong>
                                        </div>
                                        <div style={{flex: '1', overflow: 'hidden'}}>
                                            <div style={{fontWeight: 500}}>{email.subject}</div>
                                            <div style={{fontSize: '14px', color: 'var(--gray-500)', whiteSpace: 'nowrap', overflow: 'hidden', textOverflow: 'ellipsis'}}>
                                                {email.body_preview || email.body_text?.substring(0, 100)}
                                            </div>
                                        </div>
                                        <div style={{flex: '0 0 120px', textAlign: 'right', fontSize: '13px', color: 'var(--gray-500)'}}>
                                            {new Date(email.received_at || email.created_at).toLocaleDateString('de-DE')}
                                        </div>
                                    </div>
                                ))
                            )}
                        </div>
                    </div>
                );
            };

            const renderComposerModal = () => {
                if (!showComposerModal) return null;

                const variables = [
                    { name: 'firmenname', label: 'Firmenname' },
                    { name: 'ansprechpartner', label: 'Ansprechpartner' },
                    { name: 'telefon', label: 'Telefon' },
                    { name: 'email', label: 'E-Mail' },
                    { name: 'datum', label: 'Datum' }
                ];

                return (
                    <div className={`modal-overlay ${showComposerModal ? 'show' : ''}`} onClick={() => setShowComposerModal(false)}>
                        <div className="modal" onClick={(e) => e.stopPropagation()}>
                            <div className="modal-header">
                                <h3>
                                    <span>✍️</span> Neue E-Mail verfassen
                                </h3>
                                <button className="modal-close" onClick={() => setShowComposerModal(false)}>×</button>
                            </div>

                            <div className="modal-body">
                                {/* Template Selection */}
                                {templates.length > 0 && (
                                    <div className="form-group">
                                        <label className="form-label">📝 Template verwenden</label>
                                        <select
                                            className="form-select"
                                            value={composerData.template}
                                            onChange={(e) => applyTemplate(e.target.value)}
                                        >
                                            <option value="">Kein Template</option>
                                            {templates.map(template => (
                                                <option key={template.id} value={template.id}>{template.name}</option>
                                            ))}
                                        </select>
                                    </div>
                                )}

                                {/* Variable Insertion */}
                                <div className="variable-section">
                                    <span className="variable-label">🏷️ Variablen einfügen:</span>
                                    <div className="variable-grid">
                                        {variables.map(variable => (
                                            <button
                                                key={variable.name}
                                                type="button"
                                                className="variable-btn"
                                                onClick={() => insertVariable(variable.name)}
                                            >
                                                {variable.label}
                                            </button>
                                        ))}
                                    </div>
                                </div>

                                {/* To Field */}
                                <div className="form-group">
                                    <label className="form-label">An: *</label>
                                    <input
                                        type="email"
                                        className="form-input"
                                        value={composerData.to_email}
                                        onChange={(e) => setComposerData({...composerData, to_email: e.target.value})}
                                        placeholder="empfaenger@beispiel.de"
                                    />
                                </div>

                                {/* Subject */}
                                <div className="form-group">
                                    <label className="form-label">Betreff: *</label>
                                    <input
                                        type="text"
                                        className="form-input"
                                        value={composerData.subject}
                                        onChange={(e) => setComposerData({...composerData, subject: e.target.value})}
                                        placeholder="E-Mail Betreff..."
                                    />
                                </div>

                                {/* Body */}
                                <div className="form-group">
                                    <label className="form-label">Nachricht: *</label>
                                    <textarea
                                        className="form-textarea"
                                        value={composerData.body_text}
                                        onChange={(e) => setComposerData({...composerData, body_text: e.target.value})}
                                        placeholder="Ihre Nachricht..."
                                        style={{minHeight: '250px'}}
                                    />
                                </div>

                                {/* Signature Selection */}
                                {signatures.length > 0 && (
                                    <div className="form-group">
                                        <label className="form-label">✍️ Signatur</label>
                                        <select
                                            className="form-select"
                                            value={composerData.signature}
                                            onChange={(e) => setComposerData({...composerData, signature: e.target.value})}
                                        >
                                            <option value="">Keine Signatur</option>
                                            {signatures.map(signature => (
                                                <option key={signature.id} value={signature.id}>{signature.name}</option>
                                            ))}
                                        </select>
                                    </div>
                                )}
                            </div>

                            <div className="modal-footer">
                                <button className="btn btn-outline" onClick={() => setShowComposerModal(false)}>
                                    Abbrechen
                                </button>
                                <button className="btn btn-primary" onClick={sendEmail} disabled={loading}>
                                    {loading ? '📤 Wird versendet...' : '📧 E-Mail senden'}
                                </button>
                            </div>
                        </div>
                    </div>
                );
            };

            // ===== MAIN RENDER =====
            return (
                <div className="app">
                    <div className="header">
                        <h1 className="header-title">📧 E-Mail System</h1>
                        <p className="header-subtitle">Verwalten Sie Ihre E-Mails professionell</p>
                    </div>

                    <div className="email-layout">
                        {renderSidebar()}
                        {renderEmailList()}
                    </div>

                    {renderComposerModal()}
                </div>
            );
        };

        // ===== RENDER APP =====
        ReactDOM.render(<EmailApp />, document.getElementById('email-app'));
    </script>
</body>
</html>