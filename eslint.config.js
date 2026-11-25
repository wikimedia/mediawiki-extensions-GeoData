'use strict';

const { defineConfig, globalIgnores } = require( 'eslint/config' );
const wikimedia = require( 'eslint-config-wikimedia/flat' );

module.exports = defineConfig( [
	globalIgnores( [
		'vendor/',

		// Language files written automatically by TranslateWiki
		'**/i18n/**/*.json',
		'!**/i18n/**/en.json',
		'!**/i18n/**/qqq.json'
	] ),

	{
		extends: [ wikimedia( 'common', 'mediawiki' ) ]
	},
	{
		// Was set by an `eslint-env es6` comment in Gruntfile.js
		files: [ 'Gruntfile.js' ],
		languageOptions: {
			ecmaVersion: 6
		}
	}
] );
