---
layout: layouts/base.njk
permalink: /directives/syntax/
title: The directive syntax
summary: How to write inline, leaf and container directives, including labels, attributes and closing fences.
section: In general
order: 1
---
{% raw %}


This page is the syntax itself, without either library in it. It is implemented by
`markdown-office/commonmark-generic-directives` and it is what both halves of the suite parse.

## Three shapes, and the colons are the difference

| Shape | Written | Applies | Contains |
| --- | --- | --- | --- |
| Text | `:name[label]{attrs}` | inline | nothing |
| Leaf | `::name[label]{attrs}` | block, one line | nothing |
| Container | `:::name{attrs}` … `:::` | block | any Markdown |

A leaf has **no body**. It is one line, and the line after it is not part of it. That is
deliberate: a leaf written on the line before a paragraph would otherwise swallow the paragraph.

```markdown
::image[Chart]{src="a.png"}
The paragraph below is not part of the leaf.
```

## Names

```php
DirectiveSyntax::NAME  // '[A-Za-z][A-Za-z0-9_-]*'
```

A letter, then letters, digits, `_` and `-`. A name may not start with a digit, and `.` and `:`
are not name characters — so `::2fast` is text, not a directive.

There are **no namespace prefixes in document syntax**. `w:toc` is not a directive; it is text.
Attribute *keys* may contain `:` and `-`, which is a different thing:

```markdown
::note{data-x=1 xml:lang="en"}
```

parses, with two attributes: `data-x` and `xml:lang`.

## Labels

In version 0.5, **an inline label must touch the name**. For example,
`:badge[Ready]` is a directive, while `:badge [Ready]` remains text. The parser
accepts an empty label. If a custom directive only needs attributes, migrate
`:icon{size=2}` to `:icon[]{size=2}`. A renderer can impose further rules.
Presentation text styles require a nonempty label.

Leaf and container labels are optional. A line containing just `::toc` still
requests a table of contents in Word. The block parser uses this pattern for
the optional label.

```php
DirectiveSyntax::LABEL  // '(?:\[([^\]\[]*)\])?'
```

A `[` inside a label has no closing partner, so the directive is left as literal text — which is
the recoverable outcome. There is no escape character anywhere in this grammar, so there is no
way to write a `]` in a label.

## Attributes

Four forms, and they are all of them:

```text
{width=50%}          bare value, runs to whitespace
{title="a b c"}      double-quoted, so spaces survive
{title='a "b" c'}    single-quoted, so double quotes survive
{wide}               no value at all — present and true
{#lead .terse}       shorthand: # sets id, . appends to class
```

Three edge cases that catch people out:

- **`{wide=}` is the empty string, not `true`.** `{wide}` is `true`; `{wide=}` is `''`. A bare key
  with no equals sign is the one that means true.
- **No whitespace around `=`.** `{a = 1}` is two bare attributes called `a` and `1`, both true.
- **A bare value stops at whitespace, `{` or `}`.** `{expr=a=b}` is one attribute whose value is
  `a=b`.

Inline shorthands follow the label, as in `:badge[Ready].green`. A block
directive can omit the label. Keep the shorthand tokens together.

```markdown
::note#lead.terse{title="x"}   parses: id=lead, class=terse, title=x
::note #lead .terse {title="x"} does not parse
```

Where both are given, the braces win: `{#fromBraces}` beats a bare `#fromBare`.

## Fences

A container closes on a line of **at least as many** colons as opened it:

```markdown
:::: outer
::: inner
:::
::::
```

Four colons to open, three nested, three to close the inner, four to close the outer. A `:::`
inside does not close a `::::`.

Inside a list item, count indentation from the start of the item's content.
After `- a`, four spaces before `:::` leave two columns of indentation, so
the fence closes the directive. Six spaces leave four columns and the line
stays in the item. A fence inside a fenced code block or an open HTML comment
stays literal.

The opening line may also end in colons, which mean nothing — as long as something else is on the
line, because `:::` alone is how a container closes:

```markdown
:::::::::::: SPOILER ::::::::::::We're going to spoil it in three
easy steps:
::::::::::::::::::::::::::::::::::
```

A container with **no name** is legal, and only with three or more colons:

```markdown
::: {.myClass}
some markdown
:::
```

The name has to be there for a leaf, because a leaf has nowhere to put the name otherwise — an
empty element in place of what the author wrote is not a recoverable outcome. `:: {.myClass}` is
literal text.

## What is deliberately not a directive

- `Note: prose` — a colon before a space
- `3:2`, `10:30` — a colon between digits
- `status:error` — a word before the colon
- `    :::a` — four spaces of indent, which is a code block in CommonMark
- anything inside a fenced or indented code block

## The one thing worth knowing before you rely on it

**`__toString()` does not round-trip a value containing a double quote.** It writes `\"`, and the
reader has no escape handling, so the value comes back split:

```php
in  : {q="say \"hi\""}
out : {q="say \"hi\""}
back: {q="say \"", hi=true}      ← corrupted
```

The package documents the round trip on its own example, which has no quotes in it and does round
trip. The general claim is not true, and this page says so rather than repeating it.

{% endraw %}
