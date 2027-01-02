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

    Alpine.data('mobileMenu', () => ({
        previousFocus: null,

        init() {
            this.$watch('$store.ui.menuOpen', (open) => {
                this.setPageInert(open);

                if (open) {
                    this.previousFocus = document.activeElement;
                    this.$nextTick(() => {
                        this.$el.querySelector('[data-menu-initial-focus]')?.focus();
                    });
                } else {
                    const target = this.previousFocus ?? document.querySelector('[data-menu-trigger]');
                    this.previousFocus = null;
                    this.$nextTick(() => {
                        target?.focus();
                    });
                }
            });
        },

        setPageInert(open) {
            document.body.classList.toggle('overflow-hidden', open);
            document.querySelectorAll('[data-menu-background]').forEach((element) => {
                element.inert = open;
            });
        },

        trapTab(event) {
            const focusable = [
                ...this.$el.querySelectorAll(
                    'a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])',
                ),
            ].filter((element) => element.getClientRects().length > 0);

            if (focusable.length === 0) {
                return;
            }

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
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
const slideSections = [...document.querySelectorAll('[data-section-slide]')];
const stackSections = [...document.querySelectorAll('[data-fit-screen][data-sheet], [data-stack]')];
const techSections = [...document.querySelectorAll('[data-tech-section]')].filter((section) =>
    section.querySelector('[data-tech-lines]'),
);
const splitHeadings = [...document.querySelectorAll('[data-split]')];

const navShell = document.querySelector('[data-site-nav]');
let navCurrent = 0;
let navTarget = 0;
let navLastApplied = null;

const applyNav = (value) => {
    if (navLastApplied === value) {
        return;
    }

    navLastApplied = value;
    navShell.style.setProperty('--nav-p', value.toFixed(3));
};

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

const geometrySections = [...new Set([...slideSections, ...stackSections, ...techSections])];
const valueCache = new WeakMap();
const techRects = new Map();
const stackTargets = new Map();
const stackCurrent = new Map();
const stackWritten = new Map();

stackSections.forEach((section, index) => {
    section.style.setProperty('--stack-index', String(index + 1));
});

const writeVar = (element, property, value) => {
    let cache = valueCache.get(element);

    if (!cache) {
        cache = {};
        valueCache.set(element, cache);
    }

    if (cache[property] === value) {
        return;
    }

    cache[property] = value;
    element.style.setProperty(property, value);
};

const writeStack = (section, value) => {
    const rounded = value.toFixed(3);
    const stacking = value > 0.0005 && !section.classList.contains('is-stack-dormant');

    if (stacking !== section.classList.contains('is-stacking')) {
        section.classList.toggle('is-stacking', stacking);
    }

    if (stackWritten.get(section) === rounded) {
        return;
    }

    stackWritten.set(section, rounded);
    section.style.setProperty('--stack-progress', rounded);
};

const updateGeometry = () => {
    const viewport = window.innerHeight;
    const scrollY = window.scrollY;
    const rects = new Map();

    geometrySections.forEach((section) => {
        rects.set(section, section.getBoundingClientRect());
    });

    let activeStackIndex = -1;

    stackSections.forEach((section, index) => {
        const rect = rects.get(section);

        if (rect && rect.top <= 81) {
            activeStackIndex = index;
        }
    });

    stackSections.forEach((section, index) => {
        const shouldBeDormant = activeStackIndex >= 0 && index < activeStackIndex - 1;

        if (shouldBeDormant === section.classList.contains('is-stack-dormant')) {
            return;
        }

        section.classList.toggle('is-stack-dormant', shouldBeDormant);

        if (shouldBeDormant) {
            section.classList.remove('is-stacking');
            stackWritten.delete(section);
        } else {
            writeStack(section, stackCurrent.get(section) ?? 0);
        }
    });

    if (navShell) {
        navTarget = Math.min(1, Math.max(0, scrollY / 160));

        if (reduceMotion) {
            navCurrent = navTarget;
            applyNav(navCurrent);
        }
    }

    slideSections.forEach((section) => {
        const rect = rects.get(section);

        if (!rect || rect.bottom < -240 || rect.top > viewport + 240) {
            return;
        }

        const start = viewport * 0.95;
        const end = viewport * 0.35;
        let enter = (start - rect.top) / (start - end);
        enter = Math.max(0, Math.min(1, enter));
        writeVar(section, '--enter', enter.toFixed(3));
    });

    stackSections.forEach((section, index) => {
        const next = stackSections[index + 1];
        let progress = 0;

        if (next) {
            const nextTop = rects.get(next).top;

            if (section.hasAttribute('data-stack-compact')) {
                const rect = rects.get(section);
                progress = (rect.bottom - nextTop) / Math.max(1, rect.height);
            } else {
                progress = (viewport - nextTop) / (viewport - 80);
            }

            progress = Math.max(0, Math.min(1, progress));
        }

        stackTargets.set(section, progress);

        if (reduceMotion) {
            stackCurrent.set(section, progress);
            writeStack(section, progress);
        }
    });

    techSections.forEach((section) => {
        const rect = rects.get(section);

        if (rect) {
            techRects.set(section, rect);
        }
    });
};

const animateSmoothing = () => {
    let active = false;

    if (navShell && !reduceMotion) {
        const diff = navTarget - navCurrent;

        if (Math.abs(diff) > 0) {
            const next = navCurrent + diff * 0.22;

            if (Math.abs(navTarget - next) < 0.001) {
                navCurrent = navTarget;
            } else {
                navCurrent = next;
                active = true;
            }

            applyNav(navCurrent);
        }
    }

    if (!reduceMotion && stackSections.length > 0) {
        stackSections.forEach((section) => {
            const target = stackTargets.get(section) ?? 0;
            const current = stackCurrent.get(section) ?? 0;
            const next = current + (target - current) * 0.22;

            if (next !== current) {
                stackCurrent.set(section, next);
                writeStack(section, next);
            }

            if (Math.abs(target - next) > 0.001) {
                active = true;
            }
        });
    }

    return active;
};

let frameId = 0;
let geometryDirty = true;

const frame = () => {
    frameId = 0;

    if (geometryDirty) {
        geometryDirty = false;
        updateGeometry();
    }

    if (animateSmoothing()) {
        requestFrame();
    }
};

function requestFrame() {
    if (!frameId) {
        frameId = requestAnimationFrame(frame);
    }
}

const requestGeometryUpdate = () => {
    geometryDirty = true;
    requestFrame();
};

let snapEnabled = false;
let snapTimer = null;
let snapToNearest = () => {};
let updateSnapTargets = () => {};

if (
    document.documentElement.classList.contains('soft-snap') &&
    !reduceMotion &&
    window.matchMedia('(pointer: fine)').matches &&
    window.innerWidth >= 1024 &&
    window.innerHeight >= 760
) {
    snapEnabled = true;

    const snapSections = [...document.querySelectorAll('[data-sheet]:not([data-no-snap])')];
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

    updateSnapTargets = () => {
        snapTargets = snapSections.map((section) => Math.max(0, documentTop(section) - 80));
    };

    updateSnapTargets();

    snapToNearest = () => {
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
}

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

if (techSections.length > 0 && !reduceMotion && window.matchMedia('(pointer: fine)').matches) {
    const techData = new Map();
    let pointer = null;
    let pointerFrame = 0;
    let activeSection = null;

    const getTechData = (section) => {
        let data = techData.get(section);

        if (data) {
            return data;
        }

        const layer = section.querySelector('[data-tech-lines]');
        const svg = layer?.querySelector('svg');
        const lines = layer ? [...layer.querySelectorAll('.tech-line')] : [];
        const samples = lines.map((line) => {
            const length = line.getTotalLength();
            const points = [];

            for (let index = 0; index <= 12; index += 1) {
                const point = line.getPointAtLength((length * index) / 12);
                points.push(point.x, point.y);
            }

            return points;
        });

        data = {
            svg,
            lines,
            samples,
            point: svg ? svg.createSVGPoint() : null,
            hotLineState: lines.map(() => false),
        };

        techData.set(section, data);

        return data;
    };

    const clearHot = (section) => {
        if (!section) {
            return;
        }

        const data = techData.get(section);

        if (!data) {
            return;
        }

        data.lines.forEach((line, index) => {
            if (data.hotLineState[index]) {
                line.classList.remove('is-hot');
                data.hotLineState[index] = false;
            }
        });
    };

    const applyHot = (section, data, hotLines) => {
        const hotLineSet = new Set(hotLines);

        data.lines.forEach((line, index) => {
            const shouldBeHot = hotLineSet.has(index);

            if (shouldBeHot !== data.hotLineState[index]) {
                line.classList.toggle('is-hot', shouldBeHot);
                data.hotLineState[index] = shouldBeHot;
            }
        });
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

        const data = getTechData(section);

        if (!data.svg || !data.point) {
            return;
        }

        const rect = techRects.get(section) ?? section.getBoundingClientRect();
        const mx = ((pointer.clientX - rect.left) / rect.width) * 2 - 1;
        const my = ((pointer.clientY - rect.top) / rect.height) * 2 - 1;
        writeVar(section, '--mx', mx.toFixed(3));
        writeVar(section, '--my', my.toFixed(3));

        const matrix = data.svg.getScreenCTM();

        if (!matrix) {
            return;
        }

        data.point.x = pointer.clientX;
        data.point.y = pointer.clientY;
        const local = data.point.matrixTransform(matrix.inverse());
        const distances = data.samples.map((points, index) => {
            let nearest = Infinity;

            for (let pointIndex = 0; pointIndex < points.length; pointIndex += 2) {
                const distance = Math.hypot(points[pointIndex] - local.x, points[pointIndex + 1] - local.y);

                if (distance < nearest) {
                    nearest = distance;
                }
            }

            return { index, distance: nearest };
        });

        distances.sort((a, b) => a.distance - b.distance);

        const hotLines = distances
            .filter((item) => item.distance < 180)
            .slice(0, 2)
            .map((item) => item.index);

        applyHot(section, data, hotLines);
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

const marquees = [...document.querySelectorAll('.marquee')];

if (marquees.length > 0 && 'IntersectionObserver' in window) {
    const marqueeObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                entry.target.classList.toggle('is-offscreen', !entry.isIntersecting);
            });
        },
        { rootMargin: '120px 0px' },
    );

    marquees.forEach((marquee) => {
        marquee.classList.add('is-offscreen');
        marqueeObserver.observe(marquee);
    });
}

window.addEventListener(
    'scroll',
    () => {
        requestGeometryUpdate();

        if (snapEnabled) {
            clearTimeout(snapTimer);
            snapTimer = setTimeout(snapToNearest, 150);
        }
    },
    { passive: true },
);

window.addEventListener(
    'resize',
    () => {
        updateSnapTargets();
        requestGeometryUpdate();
    },
    { passive: true },
);

updateGeometry();
requestFrame();
