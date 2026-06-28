// @ts-check

/** @type {import('prettier').Config} */
const prettierConfig = {
  plugins: [
    '@prettier/plugin-php',
    'prettier-plugin-organize-imports',
    'prettier-plugin-sql',
  ],
  singleQuote: true,
};

/** @type {import('prettier-plugin-sql/lib').SqlBaseOptions} */
const prettierPluginSqlConfig = {
  dataTypeCase: 'upper',
  expressionWidth: 80,
  functionCase: 'upper',
  keywordCase: 'upper',
  language: 'mysql',
};

const prettierPluginPhpConfig = {
  phpVersion: '7.2',
};

export default {
  ...prettierConfig,
  ...prettierPluginSqlConfig,
  ...prettierPluginPhpConfig,
};
