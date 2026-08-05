<?php
/*
╔══════════════════════════════════════════════════════════════╗
║                  INCLUDED: TOOL HELPER FILE                  ║
╚══════════════════════════════════════════════════════════════╝
*/

/* ========================================================
    //ANCHOR [TOOL_JSONLD]
    FUNCTION: zcom_tool_jsonld
-----------------------------------------------------------
    Parameters: string $name, string $description
    Returns: array
    Description: Builds the schema.org SoftwareApplication JSON-LD block used by
                 every /tools/*.php page so rich results stay consistent.
    UniqueID: 900101
=========================================================== */
function zcom_tool_jsonld($name, $description) {
    return [
        "@context" => "https://schema.org",
        "@type" => "SoftwareApplication",
        "name" => $name,
        "description" => $description,
        "applicationCategory" => "DeveloperApplication",
        "operatingSystem" => "Any",
        "browserRequirements" => "Requires JavaScript",
        "offers" => [
            "@type" => "Offer",
            "price" => "0",
            "priceCurrency" => "USD"
        ],
        "provider" => [
            "@type" => "Organization",
            "name" => "ZCOM Studios",
            "url" => "https://zcomstudios.com"
        ]
    ];
}

/* ========================================================
    //ANCHOR [TOOL_BREADCRUMB]
    FUNCTION: zcom_tool_breadcrumb
-----------------------------------------------------------
    Parameters: string $name
    Returns: string (HTML)
    Description: Renders the Home / Tools / <name> breadcrumb trail for a tool page.
    UniqueID: 900102
=========================================================== */
function zcom_tool_breadcrumb($name) {
    $safe = htmlspecialchars($name);
    return '<nav class="tool-breadcrumb" aria-label="breadcrumb">'
         . '<a href="/index.php">Home</a>'
         . '<span class="sep">/</span>'
         . '<a href="/tools.php">Tools</a>'
         . '<span class="sep">/</span>'
         . '<span>' . $safe . '</span>'
         . '</nav>';
}

/* ========================================================
    //ANCHOR [TOOL_LIST]
    FUNCTION: zcom_get_tools
-----------------------------------------------------------
    Parameters: N/A
    Returns: array
    Description: Reads the tool registry from data/tools.json. Returns an empty
                 array if the registry is missing or malformed so the page still renders.
    UniqueID: 900103
=========================================================== */
function zcom_get_tools() {
    $path = __DIR__ . '/../data/tools.json';

    if (!is_readable($path)) {
        return [];
    }

    $decoded = json_decode(file_get_contents($path), true);

    return is_array($decoded) ? $decoded : [];
}
?>
