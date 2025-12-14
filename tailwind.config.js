import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                midnight: {
                    50: '#f0f4ff',
                    100: '#e0e9ff',
                    200: '#c7d6ff',
                    300: '#a5b8ff',
                    400: '#8191ff',
                    500: '#6366f1',
                    600: '#4f46e5',
                    700: '#4338ca',
                    800: '#1e1b4b',
                    900: '#0f0c29',
                    950: '#0a0820',
                },
                netflix: {
                    red: '#e50914',
                    black: '#141414',
                    gray: '#2f2f2f',
                },
            },
            backgroundImage: {
                'midnight-gradient': 'linear-gradient(135deg, #0f0c29 0%, #24243e 50%, #1e1b4b 100%)',
                'blue-gradient': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'sky-gradient': 'linear-gradient(135deg, #74b9ff 0%, #0984e3 100%)',
                'purple-gradient': 'linear-gradient(135deg, #a29bfe 0%, #6c5ce7 100%)',
                'netflix-gradient': 'linear-gradient(135deg, #e50914 0%, #b20710 100%)',
            },
            boxShadow: {
                'midnight': '0 25px 50px -12px rgba(15, 12, 41, 0.8)',
                'blue': '0 20px 40px -12px rgba(102, 126, 234, 0.4)',
                'glow': '0 0 20px rgba(102, 126, 234, 0.3)',
                'netflix': '0 8px 32px rgba(229, 9, 20, 0.3)',
            },
            animation: {
                'fade-in-up': 'fadeInUp 0.6s ease-out',
                'fade-in': 'fadeIn 0.4s ease-out',
                'slide-in-right': 'slideInRight 0.5s ease-out',
                'bounce-gentle': 'bounceGentle 2s infinite',
                'glow-pulse': 'glowPulse 2s ease-in-out infinite alternate',
            },
            keyframes: {
                fadeInUp: {
                    '0%': { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideInRight: {
                    '0%': { opacity: '0', transform: 'translateX(30px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                bounceGentle: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                glowPulse: {
                    '0%': { boxShadow: '0 0 20px rgba(102, 126, 234, 0.3)' },
                    '100%': { boxShadow: '0 0 30px rgba(102, 126, 234, 0.6)' },
                },
            },
        },
    },

    plugins: [forms],
};
