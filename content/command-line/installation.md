---
layout: layouts/base.njk
permalink: /command-line/installation/
title: Installation
summary: One command per platform, and what each of them needs.
section: The command line
order: 0
---

`mdoffice` is the whole suite at a terminal. This page is how to get it; [Basic
use](/command-line/basic/) is how to run it.

## One command

{% tabs %}
{% tab "macOS" %}
```bash
brew tap markdown-office/mdoffice
brew install mdoffice
```
{% endtab %}
{% tab "Windows" %}
```powershell
winget install markdown-office.mdoffice
```
{% endtab %}
{% tab "Linux" %}
```bash
curl -fL -o mdoffice https://github.com/markdown-office/mdoffice/releases/download/v0.3.0/mdoffice-0.3.0-linux-x86_64 &&
  chmod +x mdoffice &&
  ./mdoffice --version
```
{% endtab %}
{% tab "PHP" %}
```bash
composer require markdown-office/mdoffice
```
{% endtab %}
{% endtabs %}

On ARM, the Linux asset is `mdoffice-0.3.0-linux-aarch64`.

[Download mdoffice 0.3.0](https://github.com/markdown-office/mdoffice/releases/tag/v0.3.0)
for any of the five platforms, or use the PHAR with PHP. The release includes
`SHA256SUMS` for all six downloads. Homebrew and WinGet update after review.
For Homebrew or WinGet, run `mdoffice --version`. For a downloaded executable,
use `./mdoffice --version` in the download directory. For the archive, use
`php mdoffice.phar --version`. In a Composer project, use `vendor/bin/mdoffice --version`.

A clone works too, and always will. The three repositories have to be side by
side, because the manifest resolves the other two by directory:

```bash
git clone https://github.com/markdown-office/mdoffice.git
git clone https://github.com/markdown-office/markdown-word.git
git clone https://github.com/markdown-office/markdown-presentation.git
cd mdoffice
composer install
php bin/mdoffice word README.md
```

## What each one needs

### The executables

Each executable includes PHP and the extensions it needs.

| | |
| --- | --- |
| `mdoffice-<version>-macos-arm64` | macOS on Apple silicon |
| `mdoffice-<version>-macos-x86_64` | macOS on Intel |
| `mdoffice-<version>-linux-x86_64` | Linux on x86-64 |
| `mdoffice-<version>-linux-aarch64` | Linux on ARM |
| `mdoffice-<version>-windows-x64.exe` | Windows on x64 |

They come from [the releases page](https://github.com/markdown-office/mdoffice/releases),
and the page carries a `SHA256SUMS` file with the checksum of each of them.

**A download in a browser asks a question on a Mac that a download in a terminal does
not.** The quarantine flag is set by the application that fetched the file rather than
by where it came from, so a file saved by a browser is quarantined and Gatekeeper
asks — the dialog that says *Apple could not check whether "mdoffice" is free of
malware that could harm your Mac or violate your privacy*. It asks because the
signature is an ad-hoc one and the binary is not notarised. Fetching the file with
`curl` does not set the flag:

```bash
curl -fL -o mdoffice https://github.com/markdown-office/mdoffice/releases/download/v0.3.0/mdoffice-0.3.0-macos-arm64 &&
  chmod +x mdoffice &&
  ./mdoffice --version
```

If the dialog appears on a file that was fetched some other way, the flag comes off
like this, and the program runs:

```bash
xattr -d com.apple.quarantine mdoffice
```

The release workflow verifies the ad-hoc signature on the Mac interpreter
before appending the PHAR. The resulting executable is not notarised.
Use the release’s `SHA256SUMS` to verify the complete download.

### The archive

The same program as a PHAR, for a machine that has PHP and would rather not download
a second copy of it:

```bash
curl -fL -o mdoffice.phar https://github.com/markdown-office/mdoffice/releases/download/v0.3.0/mdoffice-0.3.0.phar &&
  php mdoffice.phar --version &&
  php mdoffice.phar word notes.md
```

The archive carries both converter libraries inside it. It needs PHP 8.2 or newer with
`ext-dom`, `ext-gd`, `ext-mbstring`, `ext-xmlwriter` and `ext-zip`. It is published
with the executables, so it is on the same page as they are.

### Composer

`composer require markdown-office/mdoffice` gives the command as `vendor/bin/mdoffice`.

**The project has to allow a plugin.** `markdown-presentation` writes a few things a
released PHPPresentation cannot — `Table::setFirstRow()`, `AutoShape::setRoundRectCorner()`
among them — and gets them from a patch applied to the installed package. The patch is
applied by [`cweagans/composer-patches`](https://github.com/cweagans/composer-patches),
which Composer only runs when the project allows it:

```json
{
    "require": {
        "markdown-office/mdoffice": "^0.3"
    },
    "config": {
        "allow-plugins": {
            "cweagans/composer-patches": true
        }
    }
}
```

A non-interactive install stops if the plugin has no entry in `allow-plugins`.
All dependencies resolve with Composer’s default stability settings. Composer
uses Packagist for the converters when you install the CLI in your own project.

### Homebrew

The tap is [markdown-office/homebrew-mdoffice](https://github.com/markdown-office/homebrew-mdoffice),
and it writes the formula from the release: the URL of the asset and the checksum of the
file it downloads. It installs the binary for the machine it is on: Apple silicon or
Intel, x86-64 or ARM.

The tap publishes each update when the formula pull request is merged.

### WinGet

The [WinGet package](https://github.com/microsoft/winget-pkgs/tree/master/manifests/m/markdown-office/mdoffice)
installs the Windows x64 executable. Microsoft reviews the manifest for each release.
While an update is under review, you can get the new executable from the
[release page](https://github.com/markdown-office/mdoffice/releases/tag/v0.3.0).
