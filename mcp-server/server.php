<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

/*
 * Starter placeholder.
 *
 * The MCP PHP SDK API is evolving. In the next implementation step we will pin
 * and verify the exact SDK release, then implement server discovery, tool
 * registration and STDIO transport against that installed version.
 *
 * Keep STDOUT reserved for MCP protocol messages when using STDIO. Send
 * diagnostics to STDERR; never echo banners or debug output to STDOUT.
 */

fwrite(STDERR, "Magento MCP Server scaffold loaded. MCP server implementation is next.\n");
