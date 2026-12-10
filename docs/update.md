# Update to Image+ 3.x

The template variable values of Image+ 2.x are converted to the format of
Image+ 3.0 by the setup or on their first output.

The setup option **Migrate the Image+ 2.x template variables and settings** is
enabled by default. The migration converts the template variable values to the
new value format. It also converts the target width/height input options and
settings to the minimal image size input options and to the size of the image
crop. At least it converts the target ratio to the ratio of the image crop and
removes the legacy settings. The crop files of the image crops are created.
Values and crop files, that could not be converted or created, are logged in
`core/cache/logs/imageplus_migration.log`.

## ImagePlusMigration Snippet

If you want to check the migration first, disable the setup option and call the
ImagePlusMigration snippet uncached on a page, that is only visible for
administrators. The snippet output is only shown to manager users, that are sudo
users or members of the Administrator user group.

| Property | Description                                               | Default |
|----------|-----------------------------------------------------------|---------|
| dryRun   | Report the changes of the migration without saving them. | 1       |
| calls    | Migrate the ImagePlus snippet calls too.                 | 0       |

First check the changes:

```
[[!ImagePlusMigration]]
```

Migrate afterwards:

```
[[!ImagePlusMigration? &dryRun=`0`]]
```

An empty `dryRun` property keeps the dry run.

## ImagePlus Snippet Calls

The `type` property of the ImagePlus snippet is removed and the `tpl` chunk, by
default `ImagePlus.image`, is now always used. An update from Image+ 2.x with the
enabled setup option rewrites the calls in chunks, templates and resources, so
that they use the same chunk as before or the `ImagePlus.url` chunk for the URL
of the image. Calls with `type` set to `check` get the `check` property.

Of the phpThumb parameters in the `options` property, only `w`, `h`, `zc`, `f`
and `q` change the image, `zc` only trims the image from its center. Calls with
other parameters or `zc` positions are logged too.

Calls in static elements, template variable values and calls, that can't be
rewritten safely, are logged in
`core/cache/logs/imageplus_migration.log` and have to be changed manually.

!!! note "Update from Image+ 3.0.0"

    Image+ 3.0.0 did not migrate the snippet calls and an update from 3.0.0 does
    not migrate them automatically. If you updated to Image+ 3.0.0 before, check
    and migrate the calls with the ImagePlusMigration snippet. Don't do this, if
    you have already changed your calls for Image+ 3.x:

    ```
    [[!ImagePlusMigration? &calls=`1`]]
    [[!ImagePlusMigration? &calls=`1` &dryRun=`0`]]
    ```

The migration does not find calls in these places, please check them yourself:

- PHP code, i.e. `runSnippet` calls in snippets and plugins
- Fenom or pdoTools syntax
- Property sets, system settings and context settings
- Resource fields other than the content

## MIGX Configuration

The setup does not migrate the configuration of MIGX fields with the input
TV type `imageplus`. Change the JSON in the *Configs* textarea of the field and
the renderer of the grid column manually:

| Image+ 2.x       | Image+ 3.x                                                      |
|------------------|-----------------------------------------------------------------|
| `targetWidth`    | `sizes` (size of the image crop) and `minWidth` (minimal width) |
| `targetHeight`   | `sizes` (size of the image crop) and `minHeight` (minimal height) |
| `targetRatio`    | `sizes` (ratio of the image crop)                               |
| `thumbnailWidth` | `thumbnailHeight`                                               |
| `allowAltTag`    | `allowAltTag`                                                   |
| `allowCaption`   | `allowCaption`                                                  |
| `allowCredits`   | `allowCredits`                                                  |
| -                | `format`, `uploadPath`, `inlinePreview`                         |

The `sizes` property contains the image crops as a JSON string, i.e. a width of
200 and a ratio of 2.5 become one image crop with the size `200x80`:

```json
{
    "sizes": "{\"crop\": {\"name\": \"Crop\", \"size\": \"200x80\"}}",
    "minWidth": "200",
    "allowAltTag": ""
}
```

The renderer of the grid column is `ImagePlus.ColumnRenderer` instead of
`ImagePlus.MIGX_Renderer`, the old name still works. An Image+ 3.x value does not contain the
media source, so the `source` property of the ImagePlus snippet is needed for
the output of a MIGX field with a media source other than the default one. See
[Media Source of a MIGX Field](examples.md#media-source-of-a-migx-field) for the
media source, that is used for a MIGX field.

## Output Options

The migration of the snippet calls also logs the template variables with a
disabled output option **Generate Thumb URL**, since the output is always the URL
of the image crop file now, and with additional phpThumb parameters, that don't
change the image. The template variables are not changed.

## Photos with an EXIF Orientation

Browsers before 2020 showed photos without their EXIF orientation, so crops of
these photos, that were set in such a browser, refer to the photo lying on its
side. These crops have to be cropped again.
