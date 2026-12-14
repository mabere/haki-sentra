import {
    AlertCircle,
    ArrowRight,
    ArrowRightCircle,
    Award,
    Bell,
    Book,
    BookOpen,
    BookOpenCheck,
    BookOpenText,
    Check,
    CheckCircle,
    CheckCircle2,
    ChevronDown,
    Copy,
    Cpu,
    Download,
    ExternalLink,
    FileBadge,
    FileCheck,
    FileCheck2,
    FileDown,
    FilePlus,
    FileText,
    Folder,
    GitMerge,
    HandHeart,
    HelpCircle,
    Info,
    Layers,
    Layout,
    LayoutDashboard,
    Lightbulb,
    LogIn,
    Mail,
    MapPin,
    Menu,
    Newspaper,
    Paperclip,
    Phone,
    PhoneCall,
    PlusCircle,
    Search,
    SearchCheck,
    SearchX,
    ShieldCheck,
    Tag,
    UploadCloud,
    UserPlus,
    X,
    createIcons,
} from 'lucide';

const icons = {
    AlertCircle,
    ArrowRight,
    ArrowRightCircle,
    Award,
    Bell,
    Book,
    BookOpen,
    BookOpenCheck,
    BookOpenText,
    Check,
    CheckCircle,
    CheckCircle2,
    ChevronDown,
    Copy,
    Cpu,
    Download,
    ExternalLink,
    FileBadge,
    FileCheck,
    FileCheck2,
    FileDown,
    FilePlus,
    FileText,
    Folder,
    GitMerge,
    HandHeart,
    HelpCircle,
    Info,
    Layers,
    Layout,
    LayoutDashboard,
    Lightbulb,
    LogIn,
    Mail,
    MapPin,
    Menu,
    Newspaper,
    Paperclip,
    Phone,
    PhoneCall,
    PlusCircle,
    Search,
    SearchCheck,
    SearchX,
    ShieldCheck,
    Tag,
    UploadCloud,
    UserPlus,
    X,
};

window.lucide = {
    createIcons: (options = {}) => createIcons({ icons, ...options }),
};

document.addEventListener('DOMContentLoaded', () => {
    window.lucide.createIcons();

    // Unified public mobile menu toggle + aria-expanded sync
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuBtn.setAttribute('aria-expanded', String(!isHidden));
        });
    }

    // Accessible public desktop dropdowns (Click + Escape + Outside Click)
    document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        const menu = dropdown.querySelector('[data-dropdown-menu]');
        if (!trigger || !menu) return;

        trigger.addEventListener('click', () => {
            const isOpen = !menu.classList.contains('hidden');
            document.querySelectorAll('[data-dropdown]').forEach((other) => {
                if (other !== dropdown) {
                    other.querySelector('[data-dropdown-menu]')?.classList.add('hidden');
                    other.querySelector('[data-dropdown-trigger]')?.setAttribute('aria-expanded', 'false');
                }
            });
            menu.classList.toggle('hidden', isOpen);
            trigger.setAttribute('aria-expanded', String(!isOpen));
        });

        dropdown.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                menu.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.focus();
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('[data-dropdown]')) {
            document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
                dropdown.querySelector('[data-dropdown-menu]')?.classList.add('hidden');
                dropdown.querySelector('[data-dropdown-trigger]')?.setAttribute('aria-expanded', 'false');
            });
        }
    });
});
