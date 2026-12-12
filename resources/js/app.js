import {
    createIcons,
    ArrowRight, ArrowUp, Award, BadgeCheck,Briefcase, BookOpen, Building2, Calendar, CalendarDays, Check,
    ChevronDown, Clock, ClipboardCheck, ClipboardList, Cloud, Code, Compass, Download,
    ExternalLink, Factory, FileText, Globe, GraduationCap, HandHeart, HeartPulse, Hotel,
    Inbox, Landmark, Layers, LifeBuoy, LogOut, Mail, MapPin, Megaphone, Menu, MessageCircle,
    Palette, Phone, Quote, Radio, Rocket, School, ShieldCheck, ShoppingCart, Sparkles,
    Sprout, Star, Store, TrendingUp, Users, Video, X,
} from 'lucide';

document.documentElement.classList.add('js');

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.addEventListener('DOMContentLoaded', () => {
    // Icons: <i data-lucide="arrow-right"></i>
    createIcons({
        icons: {
            ArrowRight, ArrowUp, Award, BadgeCheck,Briefcase, BookOpen, Building2, Calendar, CalendarDays, Check,
            ChevronDown, Clock, ClipboardCheck, ClipboardList, Cloud, Code, Compass, Download,
            ExternalLink, Factory, FileText, Globe, GraduationCap, HandHeart, HeartPulse, Hotel,
            Inbox, Landmark, Layers, LifeBuoy, LogOut, Mail, MapPin, Megaphone, Menu, MessageCircle,
            Palette, Phone, Quote, Radio, Rocket, School, ShieldCheck, ShoppingCart, Sparkles,
            Sprout, Star, Store, TrendingUp, Users, Video, X,
        },
    });

        // Header: shadow, blur and a slimmer look once the page is scrolled
    const header = document.getElementById('site-header');
    if (header) {
        const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }
    // Mobile menu
    const toggle = document.getElementById('nav-toggle');
    const menu = document.getElementById('mobile-menu');
    if (toggle && menu) {
        const openIcon = toggle.querySelector('[data-open-icon]');
        const closeIcon = toggle.querySelector('[data-close-icon]');
        toggle.addEventListener('click', () => {
            const isOpen = menu.classList.toggle('hidden') === false;
            toggle.setAttribute('aria-expanded', String(isOpen));
            openIcon.classList.toggle('hidden', isOpen);
            closeIcon.classList.toggle('hidden', !isOpen);
        });
    }
    // Brands marquee: one shared info card that follows the hovered logo
    const marquee = document.getElementById('brand-marquee');
    const pop = document.getElementById('brand-pop');
    if (marquee && pop) {
        const el = {
            name: pop.querySelector('[data-pop-name]'),
            meta: pop.querySelector('[data-pop-meta]'),
            desc: pop.querySelector('[data-pop-desc]'),
            more: pop.querySelector('[data-pop-more]'),
            site: pop.querySelector('[data-pop-site]'),
        };
        let hideTimer;

        const hide = () => {
            pop.classList.add('hidden');
            marquee.classList.remove('is-paused');
        };
        const scheduleHide = () => { hideTimer = setTimeout(hide, 180); };

        const show = (tile) => {
            clearTimeout(hideTimer);
            const d = tile.dataset;

            el.name.textContent = d.name || '';
            el.meta.textContent = d.meta || '';
            el.meta.classList.toggle('hidden', !d.meta);
            el.desc.textContent = d.desc || '';
            el.desc.classList.toggle('hidden', !d.desc);
            el.more.href = d.href || '#';

            // Only real web addresses are linked.
            if (/^https?:\/\//i.test(d.url || '')) {
                el.site.href = d.url;
                el.site.classList.remove('hidden');
            } else {
                el.site.classList.add('hidden');
            }

            pop.classList.remove('hidden');
            marquee.classList.add('is-paused');

            const r = tile.getBoundingClientRect();
            const w = pop.offsetWidth;
            const h = pop.offsetHeight;
            const left = Math.min(Math.max(8, r.left + r.width / 2 - w / 2), window.innerWidth - w - 8);
            let top = r.bottom + 10;
            if (top + h > window.innerHeight - 8) top = Math.max(8, r.top - h - 10);
            pop.style.left = left + 'px';
            pop.style.top = top + 'px';
        };

        marquee.querySelectorAll('[data-brand-tile]').forEach((tile) => {
            tile.addEventListener('mouseenter', () => show(tile));
            tile.addEventListener('mouseleave', scheduleHide);
            tile.addEventListener('focus', () => show(tile));
            tile.addEventListener('blur', scheduleHide);
        });
        pop.addEventListener('mouseenter', () => clearTimeout(hideTimer));
        pop.addEventListener('mouseleave', scheduleHide);
        window.addEventListener('scroll', hide, { passive: true });
    }

    // Scroll reveal
    const items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        items.forEach((el) => io.observe(el));
    } else {
        items.forEach((el) => el.classList.add('is-visible'));
    }

    // Count-up numbers: <span data-count="13">13</span>
    // The real number is already in the HTML, so nothing breaks if JS is off.
    if (!reduceMotion && 'IntersectionObserver' in window) {
        document.querySelectorAll('[data-count]').forEach((el) => {
            const target = parseInt(el.dataset.count, 10);
            if (Number.isNaN(target)) return;

            const counter = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    counter.unobserve(el);

                    const duration = 1200;
                    const start = performance.now();
                    const tick = (now) => {
                        const progress = Math.min((now - start) / duration, 1);
                        el.textContent = Math.round(target * (1 - Math.pow(1 - progress, 3)));
                        if (progress < 1) requestAnimationFrame(tick);
                    };
                    requestAnimationFrame(tick);
                });
            }, { threshold: 0.5 });

            counter.observe(el);
        });
    }
});