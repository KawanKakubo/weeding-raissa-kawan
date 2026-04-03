import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { motion } from 'motion/react';

const WEDDING_DATE = new Date('2026-10-03T16:30:00-03:00');

function Countdown() {
    const getRemaining = () => {
        const now = new Date().getTime();
        const distance = WEDDING_DATE.getTime() - now;

        if (distance <= 0) {
            return { done: true, days: 0, hours: 0, minutes: 0, seconds: 0 };
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance / (1000 * 60 * 60)) % 24);
        const minutes = Math.floor((distance / (1000 * 60)) % 60);
        const seconds = Math.floor((distance / 1000) % 60);

        return { done: false, days, hours, minutes, seconds };
    };

    const [remaining, setRemaining] = useState(getRemaining);

    useEffect(() => {
        const timer = setInterval(() => {
            setRemaining(getRemaining());
        }, 1000);

        return () => clearInterval(timer);
    }, []);

    if (remaining.done) {
        return <p className="countdown-finished">Chegou o grande dia!</p>;
    }

    return (
        <div className="countdown-grid" aria-label="Contagem regressiva para o casamento">
            <div>
                <span>{String(remaining.days).padStart(2, '0')}</span>
                <small>dias</small>
            </div>
            <div>
                <span>{String(remaining.hours).padStart(2, '0')}</span>
                <small>horas</small>
            </div>
            <div>
                <span>{String(remaining.minutes).padStart(2, '0')}</span>
                <small>min</small>
            </div>
            <div>
                <span>{String(remaining.seconds).padStart(2, '0')}</span>
                <small>seg</small>
            </div>
        </div>
    );
}

function App() {
    return (
        <div className="app-shell" id="inicio">
            <main className="main-hero-only">
                <section className="hero">
                    <img
                        src="/images/looking-at-the-sea.jpg"
                        alt="Kawan e Raissa observando o mar"
                        className="hero-image photo-tone"
                        fetchPriority="high"
                        decoding="async"
                    />
                    <div className="hero-overlay" />

                    <motion.div
                        className="hero-desktop-cta"
                        initial={{ opacity: 0, y: 16 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.8, delay: 0.2, ease: [0.16, 1, 0.3, 1] }}
                    >
                        <motion.a
                            href="#"
                            className="confirm-button confirm-button-focus"
                            whileHover={{ scale: 1.06, backgroundColor: 'rgba(255, 248, 238, 0.34)' }}
                            whileTap={{ scale: 0.98 }}
                            transition={{ duration: 0.25, ease: [0.2, 0.8, 0.2, 1] }}
                        >
                            Confirme sua Presença
                        </motion.a>
                    </motion.div>

                    <motion.div
                        className="hero-bottom-stack"
                        initial={{ opacity: 0, y: 28 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.9, delay: 0.1, ease: [0.16, 1, 0.3, 1] }}
                    >
                        <h1 className="couple-signature">Raissa & Kawan</h1>
                        <motion.a
                            href="#"
                            className="confirm-button confirm-button-mobile"
                            whileHover={{ scale: 1.04, backgroundColor: 'rgba(255, 248, 238, 0.3)' }}
                            whileTap={{ scale: 0.98 }}
                            transition={{ duration: 0.25, ease: [0.2, 0.8, 0.2, 1] }}
                        >
                            Confirme sua Presença
                        </motion.a>
                        <div className="countdown-minimal">
                            <Countdown />
                        </div>
                    </motion.div>
                </section>
            </main>
        </div>
    );
}

const rootElement = document.getElementById('app');

if (rootElement) {
    createRoot(rootElement).render(<App />);
}
