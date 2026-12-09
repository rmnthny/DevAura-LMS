import { useEffect, useRef, useState } from 'react';
import { PublicHeader, PublicFooter } from './About';

const campusPhotos = [
    '/images/imgcrsl-1.jpg',
    '/images/imgcrsl-2.jpg',
    '/images/imgcrsl-3.jpg',
];

const books = [
    {
        title: 'Pride and Prejudice',
        author: 'Jane Austen',
        isbn: '9780141439518',
        volume: 'obMP1xBBhh8C',
    },
    {
        title: 'Treasure Island',
        author: 'Robert Louis Stevenson',
        isbn: '9780141321004',
        volume: 'HYuMEAAAQBAJ',
    },
    {
        title: 'Dracula',
        author: 'Bram Stoker',
        isbn: '9780141439846',
        volume: 'AEBmKZ_UdK4C',
    },
    {
        title: 'Frankenstein',
        author: 'Mary Shelley',
        isbn: '9780141439471',
        volume: '6W24a29p9GQC',
    },
    {
        title: 'A Tale of Two Cities',
        author: 'Charles Dickens',
        isbn: '9780141439600',
        volume: 'FcOsBmJCJXsC',
    },
    {
        title: 'The Outsiders',
        author: 'S. E. Hinton',
        isbn: '9780142407332',
        volume: 'QBvcCwAAQBAJ',
    },
    {
        title: 'The Adventures of Huckleberry Finn',
        author: 'Mark Twain',
        isbn: '9780141321097',
        volume: 'o3VpirNYiywC',
    },
];

// Current repository assets. Replace these with approved
// photographs of the actual library when available.
const galleryPhotos = [
    {
        src: '/images/school-building.jpg',
        label: 'School campus',
    },
    {
        src: '/images/school-sideview.jpg',
        label: 'Campus surroundings',
    },
    {
        src: '/images/imgcrsl-2.jpg',
        label: 'Upper Bicutan National High School',
    },
];

const shortcuts = [
    {
        number: '01',
        title: 'Find a Book',
        description: 'Explore featured titles and discover new stories.',
        target: 'featured-books',
    },
    {
        number: '02',
        title: 'Library Spaces',
        description: 'Take a closer look at our academic environment.',
        target: 'library-spaces',
    },
    {
        number: '03',
        title: 'Library Calendar',
        description: 'Explore the calendar and library announcements.',
        target: 'library-calendar',
    },
    {
        number: '04',
        title: 'Library Hours',
        description: 'Find the information you need before your visit.',
        target: 'library-hours',
    },
];

function coverUrl(book) {
    return `https://books.google.com/books/content?id=${encodeURIComponent(book.volume)}&printsec=frontcover&img=1&zoom=1`;
}

function bookUrl(book) {
    return `https://books.google.com/books?vid=ISBN${book.isbn}`;
}

function manilaToday() {
    const parts = new Intl.DateTimeFormat('en-US', {
        timeZone: 'Asia/Manila',
        year: 'numeric',
        month: 'numeric',
        day: 'numeric',
    }).formatToParts(new Date());

    const values = Object.fromEntries(
        parts.filter(p => p.type !== 'literal')
            .map(p => [p.type, Number(p.value)])
    );

    return values;
}

function Hero() {
    const [active, setActive] = useState(0);
    const [hovered, setHovered] = useState(false);
    const [visible, setVisible] = useState(!document.hidden);
    const [reducedMotion, setReducedMotion] = useState(
        () => window.matchMedia('(prefers-reduced-motion: reduce)').matches
    );

    useEffect(() => {
        const media = window.matchMedia('(prefers-reduced-motion: reduce)');
        const updateMotion = () => setReducedMotion(media.matches);
        const updateVisibility = () => setVisible(!document.hidden);

        media.addEventListener('change', updateMotion);
        document.addEventListener('visibilitychange', updateVisibility);

        return () => {
            media.removeEventListener('change', updateMotion);
            document.removeEventListener('visibilitychange', updateVisibility);
        };
    }, []);

    useEffect(() => {
        if (hovered || !visible || reducedMotion) return;

        const timer = window.setInterval(() => {
            setActive(index => (index + 1) % campusPhotos.length);
        }, 5000);

        return () => window.clearInterval(timer);
    }, [hovered, visible, reducedMotion]);

    return (
        <section
            className="immersive-hero"
            aria-label="Welcome to UBNHS Library"
            onMouseEnter={() => setHovered(true)}
            onMouseLeave={() => setHovered(false)}
            onFocusCapture={() => setHovered(true)}
            onBlurCapture={event => {
                if (!event.currentTarget.contains(event.relatedTarget)) {
                    setHovered(false);
                }
            }}
        >
            <div className="immersive-hero-images" aria-hidden="true">
                {campusPhotos.map((src, index) => (
                    <img
                        key={src}
                        src={src}
                        className={index === active ? 'is-active' : ''}
                        alt=""
                        fetchPriority={index === 0 ? 'high' : undefined}
                    />
                ))}
            </div>

            <div className="immersive-hero-overlay" />

            <div className="immersive-container immersive-hero-layout">
                <div className="immersive-hero-copy">
                    <span className="immersive-eyebrow light">
                        UBNHS LIBRARY
                    </span>

                    <h1>
                        More than books,
                        <br />
                        a place to <span>learn, explore,</span>
                        <br />
                        <span>and grow.</span>
                    </h1>

                    <p>
                        The UBNHS Library provides a welcoming
                        environment where students can explore
                        ideas, develop their knowledge, and
                        discover new possibilities through reading.
                    </p>

                    <div className="immersive-hero-actions">
                        <a className="immersive-btn primary" href="#featured-books">
                            Explore the Library
                        </a>
                        <a className="immersive-btn outline" href="/about">
                            Learn More
                        </a>
                    </div>
                </div>

                <div className="immersive-book-art" aria-hidden="true">
                    <div className="immersive-aura" />
                    <div className="immersive-book-stack stack-bottom" />
                    <div className="immersive-book-stack stack-top" />
                    <div className="immersive-open-book">
                        <div className="book-left-page">
                            <span /><span /><span /><span /><span />
                        </div>
                        <div className="book-right-page">
                            <span /><span /><span /><span /><span />
                        </div>
                    </div>
                    <div className="immersive-art-glow" />
                </div>
            </div>

            <div className="immersive-hero-dots" aria-label="Campus slides">
                {campusPhotos.map((_, index) => (
                    <button
                        type="button"
                        key={index}
                        className={index === active ? 'active' : ''}
                        aria-label={`Show campus photo ${index + 1}`}
                        aria-pressed={index === active}
                        onClick={() => setActive(index)}
                    />
                ))}
            </div>
        </section>
    );
}

function Shortcuts() {
    return (
        <nav className="immersive-shortcuts immersive-container"
             aria-label="Explore the library">
            {shortcuts.map(item => (
                <a className="immersive-shortcut" href={`#${item.target}`}
                   key={item.number}>
                    <span className="immersive-shortcut-number">
                        {item.number}
                    </span>
                    <span className="immersive-shortcut-copy">
                        <strong>{item.title}</strong>
                        <small>{item.description}</small>
                    </span>
                    <span className="immersive-shortcut-arrow" aria-hidden="true">
                        →
                    </span>
                </a>
            ))}
        </nav>
    );
}

function shuffle(items) {
    const result = [...items];

    for (let i = result.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [result[i], result[j]] = [result[j], result[i]];
    }

    return result;
}

function FeaturedBooks() {
    const [order, setOrder] = useState(books);
    const [offset, setOffset] = useState(0);
    const [selected, setSelected] = useState(null);
    const [announcement, setAnnouncement] = useState('');
    const dialog = useRef(null);

    useEffect(() => {
        if (selected && dialog.current && !dialog.current.open) {
            dialog.current.showModal();
        }
    }, [selected]);

    const displayed = Array.from({ length: 5 }, (_, index) =>
        order[(offset + index) % order.length]
    );

    function shuffleBooks() {
        let next = shuffle(order);

        if (next.every((book, index) => book.isbn === order[index].isbn)) {
            next = [...next.slice(1), next[0]];
        }

        setOrder(next);
        setOffset(0);
        setAnnouncement('Featured books have been updated.');
    }

    function move(direction) {
        setOffset(value =>
            (value + direction + order.length) % order.length
        );
    }

    return (
        <section id="featured-books" className="immersive-panel immersive-featured"
                 aria-labelledby="immersive-featured-title">
            <div className="immersive-featured-intro">
                <span className="immersive-eyebrow">FEATURED BOOKS</span>
                <h2 id="immersive-featured-title">
                    Discover new reads.
                </h2>
                <p>
                    Explore a selection of classic and popular
                    literature, and find stories that invite
                    you to see the world in a different way.
                </p>
                <button type="button" className="immersive-btn primary"
                        onClick={shuffleBooks}>
                    Shuffle Books
                </button>
            </div>

            <div className="immersive-featured-gallery">
                <button type="button" className="immersive-slider-arrow"
                        onClick={() => move(-1)}
                        aria-label="Previous featured books">‹</button>

                <div className="immersive-book-row">
                    {displayed.map(book => (
                        <button type="button" key={book.isbn}
                                className="immersive-featured-book"
                                onClick={() => setSelected(book)}>
                            <span className="immersive-featured-cover">
                                <img src={coverUrl(book)}
                                     alt={`Cover of ${book.title}`}
                                     loading="lazy"
                                     referrerPolicy="no-referrer" />
                            </span>
                            <strong>{book.title}</strong>
                            <small>{book.author}</small>
                            <span className="immersive-book-more">
                                Explore book
                            </span>
                        </button>
                    ))}
                </div>

                <button type="button" className="immersive-slider-arrow"
                        onClick={() => move(1)}
                        aria-label="Next featured books">›</button>
            </div>

            <p className="immersive-sr-only" role="status">{announcement}</p>

            <dialog ref={dialog} className="immersive-dialog"
                    onClose={() => setSelected(null)}
                    onClick={event => {
                        if (event.target === dialog.current) {
                            dialog.current.close();
                        }
                    }}>
                {selected && (
                    <div className="immersive-book-dialog">
                        <button type="button" className="immersive-dialog-close"
                                onClick={() => dialog.current.close()}>
                            Close
                        </button>
                        <img src={coverUrl(selected)}
                             alt={`Cover of ${selected.title}`}
                             referrerPolicy="no-referrer" />
                        <div>
                            <span className="immersive-eyebrow">BOOK DISCOVERY</span>
                            <h2>{selected.title}</h2>
                            <p className="immersive-author">
                                Written by {selected.author}
                            </p>
                            <p>
                                Discover publication information and
                                available previews through Google Books.
                                This recommendation does not indicate
                                physical availability in the school library.
                            </p>
                            <a className="immersive-btn primary"
                               href={bookUrl(selected)}
                               target="_blank" rel="noopener noreferrer">
                                View on Google Books
                            </a>
                        </div>
                    </div>
                )}
            </dialog>
        </section>
    );
}

function LibrarySpaces() {
    const [selectedPhoto, setSelectedPhoto] = useState(null);
    const dialog = useRef(null);

    useEffect(() => {
        if (selectedPhoto && dialog.current && !dialog.current.open) {
            dialog.current.showModal();
        }
    }, [selectedPhoto]);

    return (
        <section id="library-spaces" className="immersive-panel immersive-spaces"
                 aria-labelledby="immersive-spaces-title">
            <div className="immersive-spaces-copy">
                <span className="immersive-eyebrow">OUR LEARNING SPACES</span>
                <h2 id="immersive-spaces-title">
                    A welcoming place<br />to discover and learn.
                </h2>
                <p>
                    Explore the school environment that supports
                    learning, curiosity, and meaningful academic
                    experiences. Photographs of the library interior
                    will be added once available.
                </p>
                <button type="button" className="immersive-btn primary"
                        onClick={() => setSelectedPhoto(galleryPhotos[0])}>
                    View Gallery
                </button>
            </div>

            <div className="immersive-gallery-stack">
                {galleryPhotos.map((photo, index) => (
                    <button type="button" key={photo.src}
                            className={`immersive-gallery-photo photo-${index + 1}`}
                            aria-label={`View ${photo.label}`}
                            onClick={() => setSelectedPhoto(photo)}>
                        <img src={photo.src} alt={photo.label} loading="lazy" />
                    </button>
                ))}
            </div>

            <dialog ref={dialog} className="immersive-dialog gallery-dialog"
                    onClose={() => setSelectedPhoto(null)}
                    onClick={event => {
                        if (event.target === dialog.current) {
                            dialog.current.close();
                        }
                    }}>
                {selectedPhoto && (
                    <div className="immersive-gallery-dialog">
                        <button type="button" className="immersive-dialog-close"
                                onClick={() => dialog.current.close()}>
                            Close
                        </button>
                        <img src={selectedPhoto.src} alt={selectedPhoto.label} />
                        <p>{selectedPhoto.label}</p>
                    </div>
                )}
            </dialog>
        </section>
    );
}

function LibraryCalendar() {
    const today = manilaToday();
    const [month, setMonth] = useState(
        () => new Date(Date.UTC(today.year, today.month - 1, 1))
    );

    const year = month.getUTCFullYear();
    const monthNumber = month.getUTCMonth();
    const firstDay = month.getUTCDay();
    const daysInMonth = new Date(
        Date.UTC(year, monthNumber + 1, 0)
    ).getUTCDate();

    const cells = Array.from(
        { length: Math.ceil((firstDay + daysInMonth) / 7) * 7 },
        (_, index) => {
            const day = index - firstDay + 1;
            return day >= 1 && day <= daysInMonth ? day : null;
        }
    );

    const title = new Intl.DateTimeFormat('en-PH', {
        month: 'long',
        year: 'numeric',
        timeZone: 'UTC',
    }).format(month);

    function changeMonth(step) {
        setMonth(current =>
            new Date(Date.UTC(
                current.getUTCFullYear(),
                current.getUTCMonth() + step,
                1
            ))
        );
    }

    return (
        <div className="immersive-calendar-widget">
            <div className="immersive-calendar-heading">
                <button type="button" onClick={() => changeMonth(-1)}
                        aria-label="Previous month">‹</button>
                <h3 aria-live="polite">{title}</h3>
                <button type="button" onClick={() => changeMonth(1)}
                        aria-label="Next month">›</button>
            </div>
            <div className="immersive-calendar-days">
                {['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].map(day => (
                    <span className="weekday" key={day}>{day}</span>
                ))}
                {cells.map((day, index) => {
                    const isToday =
                        day === today.day &&
                        monthNumber + 1 === today.month &&
                        year === today.year;

                    return (
                        <span key={index}
                              className={isToday ? 'current-day' : ''}
                              aria-current={isToday ? 'date' : undefined}>
                            {day ?? ''}
                        </span>
                    );
                })}
            </div>
        </div>
    );
}

function CalendarAndHours() {
    return (
        <section className="immersive-info-grid">
            <div id="library-calendar" className="immersive-panel immersive-calendar-intro">
                <span className="immersive-eyebrow">LIBRARY CALENDAR</span>
                <h2>Stay connected with library activities.</h2>
                <p>
                    Explore the calendar to stay informed about
                    reading programs, library activities, and
                    important events when they are announced.
                </p>
                <div className="immersive-empty-events" role="status">
                    No library activities are currently listed.
                </div>
            </div>

            <div className="immersive-panel immersive-calendar-panel">
                <LibraryCalendar />
            </div>

            <div id="library-hours" className="immersive-panel immersive-hours">
                <span className="immersive-eyebrow">LIBRARY HOURS</span>
                <h2>Plan your next visit.</h2>
                <div className="immersive-hours-time">
                    8:00 AM to 5:00 PM
                </div>
                <p>
                    Displayed schedule from the current website.
                    Please confirm operating days and exceptions
                    with the school library.
                </p>
                <div className="immersive-hours-book" aria-hidden="true" />
            </div>
        </section>
    );
}

export default function Home() {
    useEffect(() => {
        document.title = 'Home | UBNHS Library';
    }, []);

    return (
        <div className="ub-about-page">
            <PublicHeader />

            <main id="main-content">
                <div className="immersive-home">
                    <Hero />
                    <div className="immersive-body">
                        <Shortcuts />
                        <div className="immersive-container immersive-sections">
                            <FeaturedBooks />
                            <LibrarySpaces />
                            <CalendarAndHours />
                        </div>
                    </div>
                </div>
            </main>

            <PublicFooter />
        </div>
    );
}
