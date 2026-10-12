<?php
/**
 * TigerROI Protected Module (AES-256)
 * Copyright (c) TigerROI
 */
if (!defined('ABSPATH') && !defined('WPINC')) { exit; }
if (!class_exists('TigerROI_Security_Core', false)) {
    $secPath = dirname(__DIR__, 2) . '/includes/core/class-tigerroi-sec-core.php';
    if (!file_exists($secPath)) {
        $secPath = dirname(__DIR__) . '/class-tigerroi-sec-core.php';
    }
    if (!file_exists($secPath)) {
        $secPath = defined('TIGERROI_PLUGIN_DIR') ? TIGERROI_PLUGIN_DIR . 'includes/core/class-tigerroi-sec-core.php' : __DIR__ . '/class-tigerroi-sec-core.php';
    }
    if (file_exists($secPath)) {
        require_once $secPath;
    }
}
eval('?>' . TigerROI_Security_Core::decrypt('p7wN3hCnhlfv8xy7+NrqsFwDgr/2FgH9ZrQrHFeuYJoV3cXttrzu0slFBTeBYvELV38o0syxXjxPl8oyME9UjcNevJCkvGdGSTXpUv0phv8/nFqkpDOdft/Rx7LccusAYYImm5lHIUyvH4bRXooyx0q6gM9p56ieAVNkXmrsgsetu2D2E+v2mA7absNQdQystbUEz8eQaWti7bUSPQPbLiMU/PALbHCZffEs+rdtGbDpkSCVyGK557WnPfDPItpMuh2R4PrNoM73RLT4C/M9ugbkt2ZZa7N8nBbW3xmYvql75LUOlGATJVSVl14b7yhqmgsZK3yOSuFjgLisgs6k51C0uhVkyWL07GewyVYtbaDiVO+TcG3x29JRGPLw/E8rDK6xIZKCSn69JCuCiMjHe7vmspaLjiNB+U7Bt1jWRKZUkB3Ad+pvxL3rD8uVWwlUuPfSj/tbG5v2PoowiKYdTa/rI+EUEH8EPe5nH3JVWrs39SFNf2efm+AqBdgWlt5cckH5XLRNdF0iW9BiJjkLKvvli/kiqXMfKhdyrit+K2GA+cCdVc+9TFwsasWyHmizB/BOpoCw2dZOI1CYwVdKjQ+1Q5GZeU/D77hGVKwCn64zXSpaoUYCkkCv23QKHTXzqbQzRhXxcwsmDwEjEZnTTfo4JIyPvT3q+yC7sdzqo3rsqlw0cUZK9vFJxjfdsMk7ADj2BMUEEf9v2d7tCKPcJDGN+YTxFbg3vyxDyY3lpJtwn9aK/Z0TB4veJyypCZOWP9LJGu8jXNXFUnTnJ/beEVhbRx9JfCeZqCDczoAxYqqTWQtKYUMQALqgBnIDANQytld0pzwx4kTX3GZ17HaRkb2DX0NDaMe7ujlWVeh5rsWtMUnJGsW2sxJgVxL2CYufbeoZio//wT4uaYU1205B4azyBFEyW08tyLw26X/5Qmy5ESy0RbJ/vktCXzu1ku+guOHoJUYIGpBRVIWwa924cXozCCEhwNHEbHjXNsXnI12d5CRSoXcaNohyuLuAdOba+Dh5zDOFZ/7ApiGvq0tIVk9vzYafKB5CpNZg+Qo8cfRfwQ2JhVd946vzUZuNMAXrIL1vAkbhgHUCMh49mZHXvstCMHTuOtDuFNmtaxvvSD0e6+u1x6F+QdWXzBY7DlyLJL5C/9sBiN4mDiL+ekcOmoI+5kjrTk8FyqvQlBVvbZgj0h6HGbLvq12miGhGJ5hnroOuFporjuE5iDPKLXH6wW9vswASzBA/kt7TOHKLa6VIcGn9NEBib5Tc0mB3jsyN84z9HkrbSjDnb3i9+f/Bw4ejpfwWvoSOtYPraSa1Kor4B+e8FuXzMvOTog1cZ7yNIH+fT6jM4jCXEurvdVJIXeNcLIGML+izSeddxe99y9VVcG+R9w94ySzgZnuhfj61WXgaRfkxYkvg2jr9qVaqTMiZ7NGBS4kW6kJ2L0QeLEgdhWVKKsN3ViiPGCKLZAfVYmDb5p0jS/eNbtbcCRRD+q7Eb/m3PIvmItKxFKTs4HZZBapVs5h27gZYJQq2eNjDLHZX74pm4VCmTF3wBy0UiJIMZAFtqjB53Jl54z9jBhv0mrTB2t8GbZ2yNjHlLSyW8ScmRX4a0mD4kCl1vo3pHyp+IV8czpgcsyojSGn+RVcgQOf7843A6+XuHS0QmjiTV/8Z/EMU4Z+56lRyoSeHB/ISgMoK/QwW2WsdzrvJs16nybUnanxcBQE7yMlGXg0hfQCX+UfE7rgpMOmMqp7SkMQCbmNzGi85BCL0tfQinS6R1ia6GMRyA0dBMjWXDNPQiVDRYLsVm4nY5HhFUsT5Qmdy9jEiIFYXYjUrIPD1SfQqjjA4GuNdJ616tGIbZVu9fBv09syMAznl/c6UKdqTA+qURTfBfGq730nwo2SvAkQ7HR1JQfCWfzrmIG6eGhYM8o04wL/pdcub23vsEERSksr3UGASNXwzmUixwbtAqBPieWe6c9dksy1qLDkWeQqMPqT2t91fYE6dZk5o94F6QbHcBMDa1wzzt8Lr4q6amXJWogYy4quqjLAuqI1aTLPUNSFv2Rb9WCrOQZhYJZt6z7kZirMlFYZAq1INpE4aKzUSYZwvQufffOH0taZ6ZRLF'));
