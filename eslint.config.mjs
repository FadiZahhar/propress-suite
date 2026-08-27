export default [
	{
		files: ["**/*.js"],
		ignores: ["node_modules/**", "vendor/**", "dist/**"],
		languageOptions: {
			ecmaVersion: 2022,
			sourceType: "script",
			globals: {
				window: "readonly",
				document: "readonly",
				console: "readonly",
				process: "readonly",
				wp: "readonly"
			}
		},
		rules: {
			"no-undef": "error",
			"no-unused-vars": ["error", { "argsIgnorePattern": "^_" }],
			"no-console": "off"
		}
	}
];
