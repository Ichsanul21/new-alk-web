import './bootstrap';

if (document.querySelector('[data-wysiwyg]')) {
    import('./wysiwyg').then(({ initWysiwyg }) => initWysiwyg());
}

const anchorMap = {
    tentang: 'about',
    arah: 'direction',
    layanan: 'services',
    karya: 'work',
    proses: 'process',
    catatan: 'notes',
    kontak: 'contact',
};

const reverseAnchorMap = Object.fromEntries(
    Object.entries(anchorMap).map(([id, en]) => [en, id]),
);

document.addEventListener('alpine:init', () => {
    Alpine.store('ui', {
        menuOpen: false,
    });

    Alpine.data('backToTop', () => ({
        go() {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
        },
    }));
});

document.addEventListener('click', (event) => {
    const link = event.target.closest('[data-locale-switch]');

    if (!link || !link.dataset.home || !window.location.hash) {
        return;
    }

    const current = window.location.hash.replace('#', '');
    const target = link.dataset.to === 'en' ? anchorMap[current] : reverseAnchorMap[current];

    if (target) {
        event.preventDefault();
        window.location.href = `${link.href}#${target}`;
    }
});

const revealItems = document.querySelectorAll('[data-reveal]');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const navShell = document.querySelector('[data-site-nav]');

if (navShell) {
    let current = 0;
    let target = 0;
    let frame = 0;

    const applyNav = (value) => {
        navShell.style.setProperty('--nav-p', value.toFixed(3));
    };

    const animateNav = () => {
        current += (target - current) * 0.22;

        if (Math.abs(target - current) < 0.001) {
            current = target;
            applyNav(current);
            frame = 0;

            return;
        }

        applyNav(current);
        frame = requestAnimationFrame(animateNav);
    };

    const updateNav = () => {
        target = Math.min(1, Math.max(0, window.scrollY / 160));

        if (reduceMotion) {
            current = target;
            applyNav(current);

            return;
        }

        if (!frame) {
            frame = requestAnimationFrame(animateNav);
        }
    };

    updateNav();
    window.addEventListener('scroll', updateNav, { passive: true });
}

if (reduceMotion || !('IntersectionObserver' in window)) {
    revealItems.forEach((element) => element.classList.add('is-revealed'));
} else {
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const insideStack = entry.target.closest('[data-fit-screen]');

                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                } else if (!insideStack) {
                    entry.target.classList.remove('is-revealed');
                }
            });
        },
        { threshold: 0.08, rootMargin: '0px 0px -8% 0px' },
    );

    revealItems.forEach((element) => revealObserver.observe(element));
}

const slideSections = document.querySelectorAll('[data-section-slide]');

if (slideSections.length > 0) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
        slideSections.forEach((section) => section.classList.add('is-current'));
    } else {
        document.documentElement.classList.add('slide-ready');

        const slideObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    const section = entry.target;

                    if (entry.isIntersecting) {
                        section.classList.add('is-current');
                        section.classList.remove('is-past');
                    } else {
                        section.classList.remove('is-current');

                        if (entry.boundingClientRect.top < 0) {
                            section.classList.add('is-past');
                        } else {
                            section.classList.remove('is-past');
                        }
                    }
                });
            },
            { threshold: 0.16, rootMargin: '-6% 0px -6% 0px' },
        );

        slideSections.forEach((section) => slideObserver.observe(section));

        requestAnimationFrame(() => {
            slideSections.forEach((section) => {
                const rect = section.getBoundingClientRect();

                if (rect.top < window.innerHeight * 0.6 && rect.bottom > 0) {
                    section.classList.add('is-current');
                }
            });
        });
    }
}

const progressSections = [...document.querySelectorAll('[data-section-slide]')];
const stackSections = [...document.querySelectorAll('[data-fit-screen][data-sheet], [data-stack]')];

stackSections.forEach((section, index) => {
    section.style.setProperty('--stack-index', String(index + 1));
});

let stackFrame = 0;
const stackCurrent = new Map();

const animateStack = () => {
    let active = false;

    stackSections.forEach((section) => {
        const target = section._stackTarget ?? 0;
        const current = stackCurrent.get(section) ?? 0;
        const next = current + (target - current) * 0.22;

        stackCurrent.set(section, next);
        section.style.setProperty('--stack-progress', next.toFixed(3));

        if (Math.abs(target - next) > 0.001) {
            active = true;
        }
    });

    stackFrame = active ? requestAnimationFrame(animateStack) : 0;
};

if (progressSections.length > 0) {
    let progressTick = false;

    const updateSectionProgress = () => {
        progressTick = false;
        const viewport = window.innerHeight;

        progressSections.forEach((section) => {
            const rect = section.getBoundingClientRect();

            if (rect.bottom < -240 || rect.top > viewport + 240) {
                return;
            }

            const start = viewport * 0.95;
            const end = viewport * 0.35;
            let enter = (start - rect.top) / (start - end);
            enter = Math.max(0, Math.min(1, enter));
            section.style.setProperty('--enter', enter.toFixed(3));
        });

        stackSections.forEach((section, index) => {
            const next = stackSections[index + 1];
            let progress = 0;

            if (next) {
                const nextTop = next.getBoundingClientRect().top;

                if (section.hasAttribute('data-stack-compact')) {
                    const rect = section.getBoundingClientRect();
                    progress = (rect.bottom - nextTop) / Math.max(1, rect.height);
                } else {
                    progress = (viewport - nextTop) / (viewport - 80);
                }

                progress = Math.max(0, Math.min(1, progress));
            }

            section._stackTarget = progress;

            if (reduceMotion) {
                stackCurrent.set(section, progress);
                section.style.setProperty('--stack-progress', progress.toFixed(3));
            }
        });

        if (!reduceMotion && !stackFrame) {
            stackFrame = requestAnimationFrame(animateStack);
        }
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!progressTick) {
                progressTick = true;
                requestAnimationFrame(updateSectionProgress);
            }
        },
        { passive: true },
    );

    window.addEventListener('resize', updateSectionProgress, { passive: true });
    updateSectionProgress();
}

if (
    document.documentElement.classList.contains('soft-snap') &&
    !reduceMotion &&
    window.matchMedia('(pointer: fine)').matches &&
    window.innerWidth >= 1024 &&
    window.innerHeight >= 760
) {
    const snapSections = [...document.querySelectorAll('[data-sheet]:not([data-no-snap])')];
    let snapTimer = null;
    let snapFrame = 0;
    let snapping = false;

    const cancelSnap = () => {
        if (snapFrame) {
            cancelAnimationFrame(snapFrame);
            snapFrame = 0;
        }

        snapping = false;
    };

    const animateSnap = (target) => {
        const start = window.scrollY;
        const distance = target - start;
        const duration = 520;
        const startTime = performance.now();

        const step = (now) => {
            const progress = Math.min(1, (now - startTime) / duration);
            const eased = 1 - Math.pow(1 - progress, 3);

            window.scrollTo(0, start + distance * eased);

            if (progress < 1) {
                snapFrame = requestAnimationFrame(step);
            } else {
                snapFrame = 0;
                snapping = false;
            }
        };

        snapFrame = requestAnimationFrame(step);
    };

    window.addEventListener('wheel', cancelSnap, { passive: true });
    window.addEventListener('touchstart', cancelSnap, { passive: true });

    const documentTop = (element) => {
        let top = 0;
        let node = element;

        while (node) {
            top += node.offsetTop;
            node = node.offsetParent;
        }

        return top;
    };

    let snapTargets = [];

    const updateSnapTargets = () => {
        snapTargets = snapSections.map((section) => Math.max(0, documentTop(section) - 80));
    };

    updateSnapTargets();
    window.addEventListener('resize', updateSnapTargets, { passive: true });

    const snapToNearest = () => {
        if (snapping) {
            return;
        }

        const active = document.activeElement;

        if (active && active.closest('input, textarea, select, [contenteditable]')) {
            return;
        }

        const current = window.scrollY;
        let best = null;

        snapTargets.forEach((top) => {
            if (top <= current) {
                return;
            }

            const distance = top - current;

            if (distance > 8 && distance <= 80 && (!best || distance < best.distance)) {
                best = { top, distance };
            }
        });

        if (!best) {
            return;
        }

        snapping = true;
        animateSnap(best.top);
    };

    window.addEventListener(
        'scroll',
        () => {
            clearTimeout(snapTimer);
            snapTimer = setTimeout(snapToNearest, 150);
        },
        { passive: true },
    );
}

const splitHeadings = [...document.querySelectorAll('[data-split]')];

if (splitHeadings.length > 0 && !reduceMotion) {
    document.documentElement.classList.add('split-ready');

    splitHeadings.forEach((heading) => {
        if (heading.dataset.splitReady) {
            return;
        }

        const original = heading.textContent.trim();

        if (!original) {
            return;
        }

        const textNodes = [];
        const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);

        while (walker.nextNode()) {
            if (walker.currentNode.textContent.trim()) {
                textNodes.push(walker.currentNode);
            }
        }

        let wordIndex = 0;

        textNodes.forEach((node) => {
            const fragment = document.createDocumentFragment();
            const parts = node.textContent.split(/(\s+)/);

            parts.forEach((part) => {
                if (!part) {
                    return;
                }

                if (/^\s+$/.test(part)) {
                    fragment.append(document.createTextNode(' '));

                    return;
                }

                const outer = document.createElement('span');
                outer.className = 'split-word';
                outer.setAttribute('aria-hidden', 'true');
                outer.style.setProperty('--word-index', wordIndex);

                const inner = document.createElement('span');
                inner.className = 'split-word-inner';
                inner.textContent = part;

                outer.append(inner);
                fragment.append(outer);
                wordIndex += 1;
            });

            node.replaceWith(fragment);
        });

        heading.setAttribute('aria-label', original);
        heading.dataset.splitReady = 'true';
    });

    const splitObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                entry.target.classList.toggle('is-in', entry.isIntersecting);
            });
        },
        { threshold: 0.5, rootMargin: '-8% 0px -8% 0px' },
    );

    splitHeadings.forEach((heading) => splitObserver.observe(heading));
}

const techSections = [...document.querySelectorAll('[data-tech-section]')].filter((section) =>
    section.querySelector('[data-tech-lines]'),
);

if (techSections.length > 0) {
    let scrollTick = false;

    const updateTechShift = () => {
        scrollTick = false;
        const viewport = window.innerHeight;

        techSections.forEach((section) => {
            const rect = section.getBoundingClientRect();

            if (rect.bottom < -120 || rect.top > viewport + 120) {
                return;
            }

            const progress = ((rect.top + rect.height / 2) - viewport / 2) / viewport;
            const shift = Math.max(-1, Math.min(1, progress));
            section.style.setProperty('--scroll-shift', shift.toFixed(3));
        });
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!scrollTick) {
                scrollTick = true;
                requestAnimationFrame(updateTechShift);
            }
        },
        { passive: true },
    );

    window.addEventListener('resize', updateTechShift, { passive: true });
    updateTechShift();

    if (!reduceMotion && window.matchMedia('(pointer: fine)').matches) {
        let pointer = null;
        let pointerFrame = 0;
        let activeSection = null;

        const clearHot = (section) => {
            if (!section) {
                return;
            }

            section.querySelectorAll('.is-hot').forEach((element) => element.classList.remove('is-hot'));
        };

        const processPointer = () => {
            pointerFrame = 0;

            if (!pointer) {
                return;
            }

            const section = pointer.target.closest?.('[data-tech-section]');

            if (section !== activeSection) {
                clearHot(activeSection);
                activeSection = section;
            }

            if (!section) {
                return;
            }

            const layer = section.querySelector('[data-tech-lines]');
            const svg = layer?.querySelector('svg');

            if (!svg) {
                return;
            }

            const rect = section.getBoundingClientRect();
            const mx = ((pointer.clientX - rect.left) / rect.width) * 2 - 1;
            const my = ((pointer.clientY - rect.top) / rect.height) * 2 - 1;
            section.style.setProperty('--mx', mx.toFixed(3));
            section.style.setProperty('--my', my.toFixed(3));

            const matrix = svg.getScreenCTM();

            if (!matrix) {
                return;
            }

            const point = svg.createSVGPoint();
            point.x = pointer.clientX;
            point.y = pointer.clientY;
            const local = point.matrixTransform(matrix.inverse());
            const lines = [...layer.querySelectorAll('.tech-line')];
            const distances = [];

            lines.forEach((line) => {
                if (!line.techLength) {
                    line.techLength = line.getTotalLength();
                }

                let nearest = Infinity;

                for (let index = 0; index <= 6; index += 1) {
                    const sample = line.getPointAtLength((line.techLength * index) / 6);
                    const distance = Math.hypot(sample.x - local.x, sample.y - local.y);

                    if (distance < nearest) {
                        nearest = distance;
                    }
                }

                distances.push({ line, distance: nearest });
            });

            distances.sort((a, b) => a.distance - b.distance);
            lines.forEach((line) => line.classList.remove('is-hot'));
            layer.querySelectorAll('.tech-node').forEach((node) => node.classList.remove('is-hot'));

            distances
                .filter((item) => item.distance < 180)
                .slice(0, 2)
                .forEach((item) => item.line.classList.add('is-hot'));

            if (distances[0] && distances[0].distance < 200) {
                layer.querySelectorAll('.tech-node').forEach((node) => node.classList.add('is-hot'));
            }
        };

        document.addEventListener(
            'pointermove',
            (event) => {
                pointer = event;

                if (!pointerFrame) {
                    pointerFrame = requestAnimationFrame(processPointer);
                }
            },
            { passive: true },
        );

        document.addEventListener(
            'pointerleave',
            () => {
                clearHot(activeSection);
                activeSection = null;
            },
            { passive: true },
        );
    }
}
