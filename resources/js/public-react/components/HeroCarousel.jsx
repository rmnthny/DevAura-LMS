
import { useEffect, useState } from 'react';

const SLIDE_INTERVAL = 5000;

export default function HeroCarousel({ images = [] }) {
    const [activeIndex, setActiveIndex] = useState(0);
    const [isVisible, setIsVisible] = useState(
        () => !document.hidden
    );
    const [reducedMotion, setReducedMotion] = useState(
        () => window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches
    );

    const total = images.length;

    useEffect(() => {
        const updateVisibility = () => {
            setIsVisible(!document.hidden);
        };

        document.addEventListener(
            'visibilitychange',
            updateVisibility
        );

        return () => {
            document.removeEventListener(
                'visibilitychange',
                updateVisibility
            );
        };
    }, []);

    useEffect(() => {
        const media = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );

        const update = () => setReducedMotion(media.matches);

        media.addEventListener('change', update);

        return () => media.removeEventListener('change', update);
    }, []);

    useEffect(() => {
        if (total < 2 || !isVisible || reducedMotion) return;

        const timer = window.setInterval(() => {
            setActiveIndex(index => (index + 1) % total);
        }, SLIDE_INTERVAL);

        return () => window.clearInterval(timer);
    }, [total, isVisible, reducedMotion]);

    if (!total) return null;

    return (
        <section
            className="landing-hero react-hero"
            aria-labelledby="react-hero-title"
            aria-roledescription="carousel"
        >
            <div className="landing-slides" aria-hidden="true">
                {images.map((image, index) => (
                    <img
                        key={image.src}
                        className={
                            'landing-slide' +
                            (index === activeIndex
                                ? ' is-active'
                                : '')
                        }
                        src={image.src}
                        alt=""
                        fetchPriority={
                            index === 0 ? 'high' : undefined
                        }
                        loading={
                            index === 0 ? 'eager' : 'lazy'
                        }
                    />
                ))}
            </div>

            <div className="public-container landing-hero-inner">
                <div className="react-hero-copy">
                    <p className="react-hero-eyebrow">
                        UBNHS LIBRARY
                    </p>

                    <h1 id="react-hero-title">
                        Find a book.
                        <br />
                        <span>Find your space.</span>
                    </h1>

                    <p>
                        A welcoming space where students
                        can discover stories, explore ideas,
                        and find inspiration for learning.
                    </p>
                </div>
            </div>

            {total > 1 && (
                <nav
                    className="react-hero-pagination"
                    aria-label="Campus photo slides"
                >
                    {images.map((image, index) => (
                        <button
                            key={image.src}
                            type="button"
                            className={
                                'react-hero-dot' +
                                (index === activeIndex
                                    ? ' is-active'
                                    : '')
                            }
                            aria-label={
                                `Show campus photo ${index + 1}`
                            }
                            aria-current={
                                index === activeIndex
                                    ? 'true'
                                    : undefined
                            }
                            onClick={() => setActiveIndex(index)}
                        />
                    ))}
                </nav>
            )}
        </section>
    );
}
