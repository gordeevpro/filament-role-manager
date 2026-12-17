window.starterKitPermissions = ({ state, sections, labels, disabled }) => ({
    state,
    sections,
    labels,
    disabled,

    current() {
        if (Array.isArray(this.state)) {
            return this.state
        }

        return Object.values(this.state ?? {})
    },

    grantedIn(key) {
        const current = this.current()

        return this.sections[key].permissions.filter((name) => current.includes(name))
    },

    level(key) {
        const granted = this.grantedIn(key)

        for (const [level, names] of Object.entries(this.sections[key].levels)) {
            if (names.length === granted.length && names.every((name) => granted.includes(name))) {
                return level
            }
        }

        return null
    },

    summary(key) {
        const text = this.labels.count
            .replace(':granted', this.grantedIn(key).length)
            .replace(':total', this.sections[key].permissions.length)

        return this.level(key) === null ? `${this.labels.custom} · ${text}` : text
    },

    isOn(key) {
        return this.grantedIn(key).length > 0
    },

    apply(current, key, level) {
        const section = this.sections[key]
        const kept = current.filter((name) => ! section.permissions.includes(name))

        return [...kept, ...(section.levels[level] ?? [])]
    },

    setLevel(key, level) {
        if (this.disabled) {
            return
        }

        this.state = this.apply(this.current(), key, level)
    },

    toggle(key) {
        const section = this.sections[key]

        this.setLevel(key, this.isOn(key) ? 'none' : section.aliases.full)
    },

    setAll(level) {
        if (this.disabled) {
            return
        }

        let next = [...this.current()]

        for (const [key, section] of Object.entries(this.sections)) {
            next = this.apply(next, key, this.target(section, level))
        }

        this.state = next
    },

    target(section, level) {
        if (level === 'none') {
            return 'none'
        }

        if (section.kind === 'action' && level === 'view') {
            return 'none'
        }

        return section.aliases[level]
    },
})
