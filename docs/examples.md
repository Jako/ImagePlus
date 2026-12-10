*Image+* can be used for various purposes. On this page you will find some
examples of how it can be used:

### Collections

You can display the *Image+* thumbnail in a column of the Collections grid by
setting the column's renderer to *ImagePlus.ColumnRenderer*.

### MIGX

If you want to use *Image+* in MIGX, you can configure all *Image+* TV
properties with a JSON string in the *Configs* textarea in the MIGX formtabs
field. The following properties are possible:

```json
{
    "sizes":"",
    "minWidth":"",
    "minHeight":"",
    "format":"",
    "uploadPath":"",
    "thumbnailHeight":"",
    "inlinePreview":"",
    "allowAltTag":"",
    "allowCaption":"",
    "allowCredits":""
}
```

You also need to change the *Input TV Type* to `imageplus`.

You can display the thumbnail in the grid column by setting the renderer to
*ImagePlus.ColumnRenderer*. In earlier versions of MIGX, you need to edit a MIGX
configuration to do this.

To use this *Image+* MIGX field in the frontend, call the *ImagePlus Snippet*
where the value parameter is the name of the MIGX field. If the MIGX field does
not use the default media source, set its ID with the source parameter:

```html
[[ImagePlus? 
&value=`[[+migxImagePlusField]]`
&source=`2`
]]
```

This will give you the prepared URL for the cropped image instead of the raw
JSON object.

#### Media Source of a MIGX Field

An Image+ 3.x value does not contain the media source anymore. The grid column
and the update window use the media source, that MIGX selects for the field. The
first match is used:

| Priority | Media source                                                                         |
|----------|--------------------------------------------------------------------------------------|
| 1        | The *Media Source* of the field with the *Source From* `Config` and an entry for the context |
| 2        | The media source of the MIGX template variable, if the field has the *Source From* `MIGX`    |
| 3        | The media source of the template variable of the field (*Input TV*)                          |
| 4        | The default media source of the context                                                      |

The *Source From* of a field is `Config` by default, so the media source of the
MIGX template variable is ignored unless the field is set to `MIGX`. The
`sourceFrom` property in the *Configs* textarea has no effect.

The best way is to set the media source in each field with the *Source From*
`Config`, since it does not depend on other settings. Use the *Source From*
`MIGX` only if all fields of the MIGX template variable share its media source.
The `source` property of the ImagePlus snippet must be the same media source.

### getResources/pdoResources

In order for the TV to be parsed using the *getResources/pdoResources snippet*,
you need to add the following lines to your *getResources/pdoResources Snippet*
call:

```html
&includeTVs=`name_of_your_tv`
&processTVs=`name_of_your_tv`
```

In the template chunk of the *getResources/pdoResources snippet* call, you can
use the placeholder `[[+tv.name_your_TV]]` if the TV's Output Type is set to
`Image+`. Without any further changes, the placeholder will contain the URL of
the cropped image.

#### ImagePlus snippet in the template chunk

In your template chunk for calling *getResources/pdoResources Snippet*, you need
to add a parameter so that the *ImagePlus Snippet* call knows the origin ID from
which to retrieve data:

```html
&docid=`[[+id]]`
```

Here is an example of a call and configuration, where *image* is your Image+ TV:

**Snippet Call**
```
<div class="blog-articles">
[[!pdoPage?
    &element=`pdoResources`
    &tpl=`tplBlogPost`
    &limit=`11`
    &includeContent=`1`
    &showHidden=`0`
    &hideContainers=`1`
]]
</div>
<div class="blog-paging">
  [[!+page.nav]]
</div>
```

**Chunk tplBlogPost**

```html
<article class="post">
    <header class="post-header">
        <h3 class="post-title mt0 mb1"><a href="[[~[[+id]]]]">[[+longtitle:default=`[[+pagetitle]]`]]</a></h3>

    [[ImagePlus? 
        &tvname=`image` 
        &docid=`[[+id]]`
        &tpl=`tplBlogIntroImg`
    ]] 

    </header>
    <section class="post-excerpt">
         <p>[[+content:striptags:ellipsis=`255`:typography]]
         <a class="read-more" href="[[~[[+id]]]]">read more »</a></p>
    </section>
    <footer class="post-meta">
        <span class="post-author">[[+createdby:userinfo=`fullname`]]</span>
        <time class="post-date" datetime="[[+publishedon:date=`%B %e, %Y`]]">[[+publishedon:date=`%B %e, %Y`]]</time>
    </footer>
</article>
```

**Chunk tplBlogIntroImg**

```html
<div class="feature" style="margin-bottom:1rem">
    <a href="[[~[[+docid]]]]"><img src="[[+source.src:pthumb=`w=320`]]" alt="[[+alt:htmlent]]" /></a>
</div>
```

### Responsive images

If you want to display responsive images with and without the crop, you can use
the *ImagePlus Snippet*.

**Snippet Call**
```
[[ImagePlus? 
&tvname=`yourtvname` 
&options=`&w=320`
&tpl=`tplResponsiveImage`
&pagetitle=`[[*pagetitle]]`
]]
```
    
**Chunk tplResponsiveImage**
```
<picture>
    <source media="(min-width: 36em)"
            srcset="[[+source.src:pthumb=`w=1024`]] 1024w,
                [[+source.src:pthumb=`w=640`]] 640w,
                [[+source.src:pthumb=`w=320`]] 320w"
            sizes="33.3vw"/>
    <source srcset="[[+source.src:pthumb=`[[+crop.options]]&w=640`]] 2x,
                [[+source.src:pthumb=`[[+crop.options]]&w=320`]] 1x"/>
    <img src="[[+url]]" alt="[[+alt:default=`[[+pagetitle]]`:htmlent]]"/>
</picture>
```

### Image formats

The image crops are saved in the image format of the **Image Format** input
option of the TV (WebP by default). With the `format` property of the *ImagePlus
Snippet*, the crop files can be created in other image formats too, i.e. for a
picture element with a fallback for older browsers. With an empty `tpl`
property, the snippet returns the URL of the crop file.

**Picture element**
```html
<picture>
    <source type="image/avif" srcset="[[ImagePlus? &tvname=`yourtvname` &tpl=`` &format=`avif`]]"/>
    <source type="image/webp" srcset="[[ImagePlus? &tvname=`yourtvname` &tpl=`` &format=`webp`]]"/>
    <img src="[[ImagePlus? &tvname=`yourtvname` &tpl=`` &format=`jpg`]]" alt="[[*pagetitle:htmlent]]"/>
</picture>
```

The crop files in the other image formats are created on the first output. The
AVIF format needs a GD library with AVIF support on the server. Otherwise, the
snippet returns the URL of the image and the AVIF source has to be removed.

In a MIGX configuration, the image format of the crop files is set with the
`format` property, i.e. `"format":"jpg"`.
