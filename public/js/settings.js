(function () {
    'use strict';

    var KEY = 'taskpulse.settings.v1';
    var SCOPE_COOKIE = 'taskpulse_scope';
    var THEMES = ['light', 'dark', 'system'];
    var FONT_SIZES = ['small', 'normal', 'large'];

    function readScope() {
        try {
            var match = document.cookie.match(new RegExp('(?:^|;\\s*)' + SCOPE_COOKIE + '=([^;]*)'));
            return match && match[1] ? decodeURIComponent(match[1]) : 'guest';
        } catch (e) {
            return 'guest';
        }
    }

    window.TaskPulseScope = readScope;
    window.TaskPulseStorageKey = function (base) {
        return base + '.' + readScope();
    };

    function defaults() {
        return {
            theme: 'system',
            fontSize: 'normal',
            showTaskCount: true,
            notifications: { 'new': true, deadline: true, overdue: true }
        };
    }

    function clone(value) {
        return JSON.parse(JSON.stringify(value));
    }

    function read() {
        var base = defaults();
        try {
            var raw = localStorage.getItem(KEY);
            if (!raw) {
                return base;
            }
            var saved = JSON.parse(raw);
            if (saved && typeof saved === 'object') {
                if (THEMES.indexOf(saved.theme) !== -1) {
                    base.theme = saved.theme;
                }
                if (FONT_SIZES.indexOf(saved.fontSize) !== -1) {
                    base.fontSize = saved.fontSize;
                }
                if (typeof saved.showTaskCount === 'boolean') {
                    base.showTaskCount = saved.showTaskCount;
                }
                if (saved.notifications && typeof saved.notifications === 'object') {
                    ['new', 'deadline', 'overdue'].forEach(function (key) {
                        if (typeof saved.notifications[key] === 'boolean') {
                            base.notifications[key] = saved.notifications[key];
                        }
                    });
                }
            }
        } catch (e) {
            return defaults();
        }
        return base;
    }

    var state = read();
    var mql = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

    function write() {
        try {
            localStorage.setItem(KEY, JSON.stringify(state));
            return true;
        } catch (e) {
            return false;
        }
    }

    function resolvedTheme() {
        if (state.theme === 'system') {
            return mql && mql.matches ? 'dark' : 'light';
        }
        return state.theme;
    }

    function apply() {
        var root = document.documentElement;
        root.classList.toggle('dark', resolvedTheme() === 'dark');
        root.classList.remove('fs-small', 'fs-normal', 'fs-large');
        root.classList.add('fs-' + state.fontSize);
        root.classList.toggle('hide-task-count', !state.showTaskCount);
    }

    function notify(changed) {
        document.dispatchEvent(new CustomEvent('settings:changed', {
            detail: { settings: clone(state), changed: changed }
        }));
    }

    function get(key) {
        if (key === 'notifications') {
            return clone(state.notifications);
        }
        if (key.indexOf('notifications.') === 0) {
            return state.notifications[key.split('.')[1]];
        }
        return state[key];
    }

    function set(key, value) {
        if (key.indexOf('notifications.') === 0) {
            state.notifications[key.split('.')[1]] = value;
        } else if (Object.prototype.hasOwnProperty.call(state, key)) {
            state[key] = value;
        } else {
            return false;
        }
        write();
        apply();
        notify(key);
        return true;
    }

    function reset() {
        state = defaults();
        write();
        apply();
        notify('*');
    }

    window.AppSettings = {
        KEY: KEY,
        THEMES: THEMES,
        FONT_SIZES: FONT_SIZES,
        all: function () { return clone(state); },
        get: get,
        set: set,
        reset: reset,
        resolvedTheme: resolvedTheme,
        apply: apply
    };

    if (mql) {
        var onSchemeChange = function () {
            if (state.theme === 'system') {
                apply();
                notify('theme');
            }
        };
        if (mql.addEventListener) {
            mql.addEventListener('change', onSchemeChange);
        } else if (mql.addListener) {
            mql.addListener(onSchemeChange);
        }
    }

    apply();
})();
