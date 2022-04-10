module.exports = {
    "extends": ["stylelint-config-standard"],
    "rules": {
        "declaration-colon-newline-after": null,
        "value-list-comma-newline-after": null,
        "selector-list-comma-newline-after": "never-multi-line",
        "no-empty-source": null,
        "indentation": "tab",
        "no-descending-specificity": null,
        "at-rule-empty-line-before": null,
        "at-rule-no-unknown": [
            true,
            {
                "ignoreAtRules": [
                    "extend",
                    "at-root",
                    "debug",
                    "warn",
                    "error",
                    "if",
                    "else",
                    "for",
                    "each",
                    "while",
                    "mixin",
                    "include",
                    "content",
                    "return",
                    "tailwind",
                    "apply",
                    "responsive",
                    "variants",
                    "screen",
                    "function"
                ]
            }
        ]
    }
}