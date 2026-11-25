'use strict';

const { defineConfig, globalIgnores } = require( 'eslint/config' );
const wikimedia = require( 'eslint-config-wikimedia/flat' );

module.exports = defineConfig( [
	globalIgnores( [
		'vendor/'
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
