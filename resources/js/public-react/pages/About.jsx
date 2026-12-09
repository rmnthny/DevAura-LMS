
import React, { useEffect, useState } from "react";
import "../styles/public-about.css";

const ASSETS = {
  logo: "/images/school-logo.png",
  hero: "/images/imgcrsl-2.jpg",
  campus: "/images/school-sideview.jpg",
  library: "/images/imgcrsl-2.jpg",
};

const Icon = ({ name, size = 22, strokeWidth = 1.9 }) => {
  const paths = {
    book: (
      <>
        <path d="M12 7v14" />
        <path d="M3 18V5a2 2 0 0 1 2-2h3a4 4 0 0 1 4 4 4 4 0 0 1 4-4h3a2 2 0 0 1 2 2v13h-5a4 4 0 0 0-4 3 4 4 0 0 0-4-3H3Z" />
      </>
    ),
    layers: (
      <>
        <path d="m12 2 9 5-9 5-9-5 9-5Z" />
        <path d="m3 12 9 5 9-5" />
        <path d="m3 17 9 5 9-5" />
      </>
    ),
    users: (
      <>
        <circle cx="9" cy="8" r="3" />
        <path d="M3 20v-2a6 6 0 0 1 12 0v2H3Z" />
        <path d="M17 5a3 3 0 0 1 0 6M18 14a5 5 0 0 1 3 5" />
      </>
    ),
    search: (
      <>
        <circle cx="10.5" cy="10.5" r="6.5" />
        <path d="m16 16 5 5" />
      </>
    ),
    trophy: (
      <>
        <path d="M7 3h10v7a5 5 0 0 1-10 0V3Z" />
        <path d="M7 5H4v3a4 4 0 0 0 4 4M17 5h3v3a4 4 0 0 1-4 4" />
        <path d="M12 15v5M8 21h8" />
      </>
    ),
    star: (
      <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8-6.2-3.3-6.2 3.3L7 14.2 2 9.3l6.9-1L12 2Z" />
    ),
    pin: (
      <>
        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
        <circle cx="12" cy="10" r="2.5" />
      </>
    ),
    arrow: <path d="M5 12h14m-6-6 6 6-6 6" />,
    chevronRight: <path d="m9 18 6-6-6-6" />,
    chevronLeft: <path d="m15 18-6-6 6-6" />,
    chevronDown: <path d="m6 9 6 6 6-6" />,
    moon: <path d="M20.5 14.3A8.5 8.5 0 0 1 9.7 3.5 8.5 8.5 0 1 0 20.5 14.3Z" />,
    sun: (
      <>
        <circle cx="12" cy="12" r="4" />
        <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
      </>
    ),
    menu: <path d="M4 7h16M4 12h16M4 17h16" />,
    close: <path d="M5 5l14 14M19 5 5 19" />,
    external: (
      <>
        <path d="M13 5h6v6M19 5 9 15" />
        <path d="M19 13v6H5V5h6" />
      </>
    ),
    mail: (
      <>
        <rect x="3" y="5" width="18" height="14" rx="2" />
        <path d="m3 7 9 6 9-6" />
      </>
    ),
  };

  return (
    <svg
      width={size}
      height={size}
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth={strokeWidth}
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
    >
      {paths[name] || paths.arrow}
    </svg>
  );
};

const SERVICES = [
  {
    icon: "book",
    title: "Book lending and returns",
    description: "Borrow and return library materials easily.",
  },
  {
    icon: "layers",
    title: "Print and learning resources",
    description: "Access books, references, and other learning materials.",
  },
  {
    icon: "users",
    title: "Reading and study spaces",
    description: "Quiet and comfortable areas for individual or group study.",
  },
  {
    icon: "search",
    title: "Research and information support",
    description: "Get guidance and access to reliable information for school work and projects.",
  },
];

const HISTORY = [
  {
    year: "2005–2006",
    shortYear: "2005–2006",
    title: "The school opens",
    description:
      "Then Congressman Alan Peter S. Cayetano introduced House Bill No. 5554 to establish Upper Bicutan National High School. The House approved it on December 14, 2005, and the Senate received it on December 22, 2005. The bill later became law. The Department of Science and Technology, under Secretary Estrella F. Alabastro, granted use of the site behind Upper Bicutan Elementary School through a usufruct agreement with the Department of Education’s Division of Taguig City and Pateros. The school opened with 11 teachers under Mr. Nelson S. Quintong.",
  },
  {
    year: "January 2006",
    shortYear: "Jan 2006",
    title: "Community support",
    description:
      "Mr. Nestor R. Ramos took over as school head. Partnerships with nongovernmental organizations and the General Parents–Teachers Association helped provide equipment and materials.",
  },
  {
    year: "March 2006",
    shortYear: "Mar 2006",
    title: "First graduation",
    description:
      "The school held its first graduation in a ceremony on the school grounds.",
  },
  {
    year: "July 2008",
    shortYear: "2008",
    title: "Campus expansion",
    description:
      "Mr. Santiago T. Alvis led a building extension to accommodate more students and filled administrative positions to support school operations.",
  },
  {
    year: "July 2010",
    shortYear: "2010",
    title: "Facilities and staff development",
    description:
      "Mrs. Guia R. Dela Cruz improved school offices, added two fully functional computer rooms, and supported staff development.",
  },
  {
    year: "May 2014",
    shortYear: "2014",
    title: "Facilities and partnerships",
    description:
      "Dr. Gina R. Poblete assumed leadership on May 15, 2014. She led improvements in facilities and academic performance and strengthened partnerships with local government, nongovernmental organizations, and other school stakeholders.",
  },
  {
    year: "December 2020",
    shortYear: "2020",
    title: "Leadership transition",
    description:
      "Dr. Delfin R. Hernandez Jr. assumed office on December 11, 2020, when Dr. Gina R. Poblete was reassigned to Kapt. Eddie T. Reyes Integrated School.",
  },
  {
    year: "May 2022",
    shortYear: "2022",
    title: "Focus on academic excellence",
    description:
      "Dr. Gil M. Teodoro began serving as principal on May 24, 2022, with a focus on academic excellence and continuous improvement.",
  },
];

const ACHIEVEMENTS = [
  {
    icon: "trophy",
    title: "Student competitions",
    description:
      "Students earned medals in the International Olympiad in Mathematics, placed first in a national poster-making contest, and won regional Population Quiz and On-the-Spot Skills competitions.",
  },
  {
    icon: "star",
    title: "Festival and Brigada Eskwela",
    description:
      "UBNHS won the Banak Festival three consecutive times. In 2015, the school ranked first in the division as the Most Innovative Brigada Eskwela Implementer.",
  },
  {
    icon: "layers",
    title: "Teacher research",
    description:
      "Teachers became finalists in the 5th SDO TAPAT Action Research Festival. UBNHS ranked third for the number of teacher-researchers.",
  },
  {
    icon: "users",
    title: "Student welfare and partnerships",
    description:
      "The school strengthened its Child Protection and Anti-Bullying policies, maintained a child-friendly learning environment, held Senior High School career and annual parent and student orientations, and strengthened partnerships with local government and nongovernmental organizations.",
  },
];

const FAQS = [
  {
    question: "What are the library hours?",
    answer: (
      <p>
        The library hours listed by the school are from
        <strong> 8:00 AM to 5:00 PM.</strong>
      </p>
    ),
  },
  {
    question: "Where is the school located?",
    answer: (
      <>
        <p>
          Upper Bicutan National High School is in Barangay Upper Bicutan,
          Taguig City. Its 2,500-square-meter campus is behind Upper Bicutan
          Elementary School, near the DOST Complex, Camp Bagong Diwa,
          and the Justice Hall–DPWH Compound.
        </p>
        <a
          href="https://www.bing.com/maps?ty=18&q=Upper%20Bicutan%20National%20High%20School"
          target="_blank"
          rel="noopener noreferrer"
        >
          View school location <Icon name="external" size={15} />
        </a>
      </>
    ),
  },
  {
    question: "How do I contact the school?",
    answer: (
      <p>
        Email{" "}
        <a href="mailto:320605@deped.gov.ph">320605@deped.gov.ph</a>
        {" "}or visit the{" "}
        <a
          href="https://sites.google.com/deped.gov.ph/ubnhs-official/home"
          target="_blank"
          rel="noopener noreferrer"
        >
          official school website
        </a>.
      </p>
    ),
  },
];

function useTheme() {
  const [theme, setTheme] = useState(() => {
    try {
      return localStorage.getItem("theme") === "dark" ? "dark" : "light";
    } catch {
      return "light";
    }
  });

  useEffect(() => {
    document.documentElement.dataset.theme = theme;
    try {
      localStorage.setItem("theme", theme);
    } catch {
      // Browser storage may be unavailable.
    }
  }, [theme]);

  return [theme, setTheme];
}

export function PublicHeader() {
      const [theme, setTheme] = useTheme();
  const [menuOpen, setMenuOpen] = useState(false);

  useEffect(() => {
    document.body.classList.toggle("about-menu-open", menuOpen);
    return () => document.body.classList.remove("about-menu-open");
  }, [menuOpen]);

  return (
    <header className="ub-about-header">
      <div className="ub-about-container ub-about-header-inner">
        <a href="/" className="ub-about-brand">
          <img src={ASSETS.logo} alt="UBNHS school logo" />
          <span className="ub-about-brand-text">
            <small>UPPER BICUTAN NATIONAL HIGH SCHOOL</small>
            <strong>UBNHS LIBRARY</strong>
          </span>
        </a>
         <nav
            id="ub-about-navigation"
            className={`ub-about-nav ${menuOpen ? "is-open" : ""}`}
            aria-label="Main navigation"
            >
            <a
                href="/"
                className={
                window.location.pathname === "/"
                    ? "is-active"
                    : ""
                }
                aria-current={
                window.location.pathname === "/"
                    ? "page"
                    : undefined
                }
                onClick={() => setMenuOpen(false)}
            >
                Home
            </a>

            <a
                href="/about"
                className={
                window.location.pathname === "/about"
                    ? "is-active"
                    : ""
                }
                aria-current={
                window.location.pathname === "/about"
                    ? "page"
                    : undefined
                }
                onClick={() => setMenuOpen(false)}
            >
                About
            </a>

            <a href="/login">
                Login
            </a>
            </nav>


        <div className="ub-about-header-actions">
          <button
            className="ub-about-theme-button"
            type="button"
            onClick={() =>
              setTheme(theme === "dark" ? "light" : "dark")
            }
            aria-label={
              theme === "dark" ? "Switch to light mode" : "Switch to dark mode"
            }
            aria-pressed={theme === "dark"}
          >
            <Icon name={theme === "dark" ? "sun" : "moon"} size={19} />
          </button>

          <button
            type="button"
            className="ub-about-mobile-toggle"
            onClick={() => setMenuOpen(!menuOpen)}
            aria-label={menuOpen ? "Close menu" : "Open menu"}
            aria-expanded={menuOpen}
            aria-controls="ub-about-navigation"
          >
            <Icon name={menuOpen ? "close" : "menu"} />
          </button>
        </div>
      </div>
    </header>
  );
}

function AboutHero() {
  return (
    <section className="ub-about-hero" aria-labelledby="ub-about-title">
      <img
        className="ub-about-hero-image"
        src={ASSETS.hero}
        alt="Upper Bicutan National High School campus"
        fetchPriority="high"
      />

      <div className="ub-about-hero-shade" />

      <div className="ub-about-container ub-about-hero-content">
        <div className="ub-about-eyebrow">
          <span>ABOUT THE LIBRARY</span>
          <i />
        </div>

        <h1 id="ub-about-title">
          Beyond the shelves.
          <span>A place to discover.</span>
        </h1>

        <p>
          Learn more about the UBNHS Library—its purpose,
          history, achievements, and services for the
          school community.
        </p>

        <div className="ub-about-hero-actions">
          <a href="#school-history" className="ub-about-button primary">
            Explore Our Story <Icon name="chevronRight" size={18} />
          </a>

          <a href="#library-services" className="ub-about-button outline">
            Library Services <Icon name="chevronRight" size={18} />
          </a>
        </div>
      </div>
    </section>
  );
}

function SectionHeading({ number, label, children, description }) {
  return (
    <div className="ub-about-section-heading">
      <div className="ub-about-section-kicker">
        <span className="ub-about-section-number">{number}</span>
        <span className="ub-about-kicker-line" />
        <span className="ub-about-kicker-label">{label}</span>
      </div>
      <h2>{children}</h2>
      {description && <p>{description}</p>}
      <span className="ub-about-heading-underline" />
    </div>
  );
}

function LibraryOverview() {
  return (
    <section
      className="ub-about-panel ub-about-overview"
      id="library-overview"
      aria-label="Library overview"
    >
      <SectionHeading
        number="01"
        label="LIBRARY OVERVIEW"
        description="The library of Upper Bicutan National High School provides access to learning resources and spaces for reading, studying, and research. It supports the academic growth of students and the wider school community."
      >
        Library <span>overview</span>
      </SectionHeading>

      <figure className="ub-about-overview-photo">
        <img
          src={ASSETS.library}
          alt="Library and learning environment"
          loading="lazy"
        />
      </figure>

      <div
        className="ub-about-services"
        id="library-services"
        aria-label="Library services"
      >
        {SERVICES.map((service) => (
          <article className="ub-about-service" key={service.title}>
            <div className="ub-about-service-icon">
              <Icon name={service.icon} size={25} />
            </div>
            <div>
              <h3>{service.title}</h3>
              <p>{service.description}</p>
            </div>
          </article>
        ))}
      </div>
    </section>
  );
}

function SchoolHistory() {
  const [activeIndex, setActiveIndex] = useState(0);
  const active = HISTORY[activeIndex];

  const next = () => {
    setActiveIndex((current) => (current + 1) % HISTORY.length);
  };

  const previous = () => {
    setActiveIndex(
      (current) => (current - 1 + HISTORY.length) % HISTORY.length
    );
  };

  return (
    <section
      className="ub-about-panel ub-about-history"
      id="school-history"
      aria-label="School history"
    >
      <SectionHeading
        number="02"
        label="SCHOOL HISTORY"
        description="A look back at the milestones that built UBNHS and its continuing role in student learning."
      >
        Our story, <br />
        shaped by <span>learning.</span>
      </SectionHeading>

      <div className="ub-about-history-content">
        <div
          className="ub-about-year-tabs"
          role="group"
          aria-label="Select a school history milestone"
        >
          {HISTORY.map((item, index) => (
            <button
              type="button"
              key={`${item.year}-${index}`}
              className={`ub-about-year-tab ${
                activeIndex === index ? "is-active" : ""
              }`}
              onClick={() => setActiveIndex(index)}
              aria-pressed={activeIndex === index}
            >
              {item.shortYear}
            </button>
          ))}
        </div>

        <div className="ub-about-history-card">
          <div className="ub-about-history-photo">
            <img
              src={ASSETS.campus}
              alt="Upper Bicutan National High School campus"
              loading="lazy"
            />
          </div>

          <div
            className="ub-about-history-info"
            aria-live="polite"
            aria-atomic="true"
          >
            <span className="ub-about-history-date">{active.year}</span>
            <h3>{active.title}</h3>
            <p>{active.description}</p>
          </div>

          <div className="ub-about-history-controls">
            <button
              type="button"
              onClick={previous}
              aria-label="Previous history milestone"
            >
              <Icon name="chevronLeft" size={18} />
            </button>
            <button
              className="is-primary"
              type="button"
              onClick={next}
              aria-label="Next history milestone"
            >
              <Icon name="chevronRight" size={18} />
            </button>
          </div>
        </div>

        <div className="ub-about-history-progress">
          <span>
            Milestone {activeIndex + 1} of {HISTORY.length}
          </span>
          <div className="ub-about-progress-track">
            <span
              style={{
                width: `${((activeIndex + 1) / HISTORY.length) * 100}%`,
              }}
            />
          </div>
        </div>
      </div>
    </section>
  );
}

function SchoolAchievements() {
  return (
    <section
      className="ub-about-panel ub-about-achievements"
      id="school-achievements"
      aria-label="School achievements"
    >
      <SectionHeading
        number="03"
        label="SCHOOL ACHIEVEMENTS"
        description="Programs, recognitions, and initiatives that reflect the school's commitment to academic excellence, student development, and community service."
      >
        School <span>achievements</span>
      </SectionHeading>

      <div className="ub-about-achievements-content">
        <article className="ub-about-featured-achievement">
          <div>
            <span>FEATURED ACHIEVEMENT</span>
            <h3>National Achievement Test</h3>
          </div>
          <p>
            UBNHS consistently ranked highly in earlier National Achievement
            Test results. The National Capital Region recognized the school
            for achieving one of the largest gains in test scores.
          </p>
        </article>

        <div className="ub-about-achievements-grid">
          {ACHIEVEMENTS.map((achievement) => (
            <article
              className="ub-about-achievement-card"
              key={achievement.title}
            >
              <div className="ub-about-achievement-icon">
                <Icon name={achievement.icon} size={24} />
              </div>

              <div>
                <h3>{achievement.title}</h3>
                <p>{achievement.description}</p>
              </div>
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}

function FrequentlyAskedQuestions() {
  const [openIndex, setOpenIndex] = useState(null);

  return (
    <section
      className="ub-about-panel ub-about-faq"
      id="library-faq"
      aria-label="Frequently asked questions"
    >
      <SectionHeading number="04" label="FREQUENTLY ASKED QUESTIONS">
        Frequently asked <span>questions</span>
      </SectionHeading>

      <div className="ub-about-faq-list">
        {FAQS.map((faq, index) => (
          <div
            className={`ub-about-faq-item ${
              openIndex === index ? "is-open" : ""
            }`}
            key={faq.question}
          >
            <h3>
              <button
                type="button"
                id={`ub-about-question-${index}`}
                aria-expanded={openIndex === index}
                aria-controls={`ub-about-answer-${index}`}
                onClick={() =>
                  setOpenIndex(openIndex === index ? null : index)
                }
              >
                <span>{faq.question}</span>
                <Icon name="chevronDown" size={20} />
              </button>
            </h3>

            {openIndex === index && (
              <div
                className="ub-about-faq-answer"
                id={`ub-about-answer-${index}`}
                role="region"
                aria-labelledby={`ub-about-question-${index}`}
              >
                {faq.answer}
              </div>
            )}
          </div>
        ))}
      </div>
    </section>
  );
}

export function PublicFooter() {
      return (
    <footer className="ub-about-footer">
      <div className="ub-about-container ub-about-footer-grid">
        <div className="ub-about-footer-brand-column">
          <div className="ub-about-footer-brand">
            <img src={ASSETS.logo} alt="UBNHS school logo" />
            <strong>UBNHS Library</strong>
          </div>
          <p>
            The library of Upper Bicutan National High School supports
            reading, research, and learning throughout the school community.
          </p>
        </div>

        <div className="ub-about-footer-column">
          <h2>Explore</h2>
          <a href="/">Home</a>
          <a href="/about" aria-current="page">About</a>
          <a href="/login">Login</a>
        </div>

        <div className="ub-about-footer-column">
          <h2>Connect</h2>
          <a
            href="https://www.facebook.com/Ubnhspageofficial/"
            target="_blank"
            rel="noopener noreferrer"
          >
            UBNHS on Facebook <Icon name="external" size={14} />
          </a>
          <a href="mailto:320605@deped.gov.ph">
            Email the school
          </a>
        </div>

        <div className="ub-about-footer-column">
          <h2>Visit</h2>
          <p className="ub-about-footer-address">
            <Icon name="pin" size={16} />
            Upper Bicutan, Taguig City
          </p>
          <a
            href="https://www.bing.com/maps?ty=18&q=Upper%20Bicutan%20National%20High%20School"
            target="_blank"
            rel="noopener noreferrer"
          >
            View school location <Icon name="external" size={14} />
          </a>
          <a
            href="https://sites.google.com/deped.gov.ph/ubnhs-official/home"
            target="_blank"
            rel="noopener noreferrer"
          >
            Official school website <Icon name="external" size={14} />
          </a>
        </div>
      </div>
    </footer>
  );
}

export default function About() {
  useEffect(() => {
    document.title = "About | UBNHS Library";
  }, []);

  return (
    <div className="ub-about-page">
      <PublicHeader />

      <main id="main-content">
        <AboutHero />

        <div className="ub-about-main-background">
          <div className="ub-about-container ub-about-section-stack">
            <LibraryOverview />
            <SchoolHistory />
            <SchoolAchievements />
            <FrequentlyAskedQuestions />
          </div>
        </div>
      </main>

      <PublicFooter />
    </div>
  );
}
