<?php
use Mantis\Exceptions\ClientException;

form_security_validate( 'plugin_Csv_import_config_edit' );

auth_reauthenticate();
access_ensure_global_level( config_get( 'manage_plugin_threshold' ) );

$f_import_issues_threshold = gpc_get_int( 'import_issues_threshold', 70 );

if( !MantisEnum::hasValue( config_get( 'access_levels_enum_string' ), $f_import_issues_threshold ) ) {
	throw new ClientException(
		'Invalid import issues threshold',
		ERROR_INVALID_FIELD_VALUE,
		array( lang_get( 'access_level' ) )
	);
}

plugin_config_set( 'import_issues_threshold', $f_import_issues_threshold );

form_security_purge( 'plugin_Csv_import_config_edit' );

print_header_redirect( plugin_page( 'config', true ) );
