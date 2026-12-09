
import { useState } from 'react';

const BOOKS = [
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
        title: 'The Adventures of Huckleberry Finn',
        author: 'Mark Twain',
        isbn: '9780141321097',
        volume: 'o3VpirNYiywC',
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
        title: 'Frankenstein',
        author: 'Mary Shelley',
        isbn: '9780141439471',
        volume: '6W24a29p9GQC',
    },
];

function getCover(book) {
    return (
        'https://books.google.com/books/content?id=' +
        encodeURIComponent(book.volume) +
        '&printsec=frontcover&img=1&zoom=1'
    );
}

function getBookLink(book) {
    return (
        'https://books.google.com/books?vid=ISBN' +
        encodeURIComponent(book.isbn)
    );
}

function shuffleList(items) {
    const result = [...items];

    for (let i = result.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));

        [result[i], result[j]] = [
            result[j],
            result[i],
        ];
    }

    return result;
}

export default function FeaturedBooks() {
    const [visibleBooks, setVisibleBooks] = useState(
        BOOKS.slice(0, 5)
    );

    const [selectedBook, setSelectedBook] = useState(null);

    const [announcement, setAnnouncement] = useState('');

    function handleShuffle() {
        const currentIds = new Set(
            visibleBooks.map(book => book.isbn)
        );

        let next = shuffleList(BOOKS).slice(0, 5);

        if (next.every(book => currentIds.has(book.isbn))) {
            const replacement = BOOKS.find(
                book => !currentIds.has(book.isbn)
            );

            if (replacement) {
                next[4] = replacement;
            }
        }

        setVisibleBooks(next);
        setAnnouncement(
            'The featured book selection has been updated.'
        );
    }

    return (
        <section
            className="react-featured react-glass-panel"
            aria-labelledby="react-featured-title"
        >
            <div className="react-featured-heading">
                <div className="react-featured-intro">
                    <span className="react-section-eyebrow">
                        FEATURED BOOKS
                    </span>

                    <h2 id="react-featured-title">
                        Discover stories worth exploring.
                    </h2>

                    <p>
                        Explore a thoughtfully selected
                        collection of literature, where
                        every book offers a new perspective,
                        an unforgettable character, or
                        a story waiting to be discovered.
                    </p>
                </div>

                <button
                    type="button"
                    className="react-shuffle-button"
                    onClick={handleShuffle}
                >
                    Shuffle Books
                </button>
            </div>

            <p className="react-screen-reader" role="status">
                {announcement}
            </p>

            <div className="react-books-grid">
                {visibleBooks.map(book => (
                    <button
                        key={book.isbn}
                        type="button"
                        className="react-book-card"
                        onClick={() => setSelectedBook(book)}
                        aria-label={
                            'View details for ' + book.title
                        }
                    >
                        <span className="react-book-cover">
                            <img
                                src={getCover(book)}
                                alt={'Cover of ' + book.title}
                                loading="lazy"
                                decoding="async"
                                referrerPolicy="no-referrer"
                            />
                        </span>

                        <span className="react-book-info">
                            <strong>{book.title}</strong>

                            <span className="react-book-author">
                                {book.author}
                            </span>

                            <span className="react-book-link">
                                Explore book
                            </span>
                        </span>
                    </button>
                ))}
            </div>

            {selectedBook && (
                <div
                    className="react-book-modal-backdrop"
                    onMouseDown={event => {
                        if (event.target === event.currentTarget) {
                            setSelectedBook(null);
                        }
                    }}
                >
                    <div
                        className="react-book-modal"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="react-book-modal-title"
                        onKeyDown={event => {
                            if (event.key === 'Escape') {
                                setSelectedBook(null);
                            }
                        }}
                    >
                        <button
                            type="button"
                            className="react-book-modal-close"
                            onClick={() => setSelectedBook(null)}
                            aria-label="Close book details"
                            autoFocus
                        >
                            Close
                        </button>

                        <div className="react-book-modal-content">
                            <img
                                src={getCover(selectedBook)}
                                alt={
                                    'Cover of ' +
                                    selectedBook.title
                                }
                            />

                            <div>
                                <span className="react-section-eyebrow">
                                    BOOK DISCOVERY
                                </span>

                                <h3 id="react-book-modal-title">
                                    {selectedBook.title}
                                </h3>

                                <p className="react-book-modal-author">
                                    Written by {selectedBook.author}
                                </p>

                                <p>
                                    Discover more about this
                                    title through Google Books,
                                    where you can explore
                                    available previews and
                                    publication information.
                                </p>

                                <a
                                    href={getBookLink(selectedBook)}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="react-book-external"
                                >
                                    Continue to Google Books
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </section>
    );
}
