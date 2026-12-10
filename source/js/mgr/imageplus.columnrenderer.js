/**
 * Image+ Column Renderer
 *
 * @package imageplus
 * @subpackage script
 * @return {string}
 */

/**
 * Get the media source of the field of a grid column. MIGX stores it as `&source=2` in the pathconfigs of the grid
 * store, which are indexed by the column index.
 */
ImagePlus.util.getColumnSource = function (store, colIndex) {
    var pathConfig = (store && store.pathconfigs) ? store.pathconfigs[colIndex] : '';
    var match = (typeof pathConfig === 'string') ? pathConfig.match(/(?:^|&)source=(\d+)/) : null;
    return match ? match[1] : null;
};

/**
 * Render the thumbnail of an Image+ value in a grid column, i.e. in MIGX or Collections
 */
ImagePlus.ColumnRenderer = function (json, metaData, record, rowIndex, colIndex, store) {
    if (!json) {
        return '';
    }
    // The media source of a MIGX field, otherwise the thumbnail processor searches the media source
    var columnSource = ImagePlus.util.getColumnSource(store, colIndex);
    var data = ImagePlus.util.parseFileValue(json);
    var url, cls = 'imageplus';
    if (data.sourceImg) {
        // Image+ value before 3.0, the crop is optional
        var params = {
            src: data.sourceImg.src,
            source: data.sourceImg.source || MODx.config.default_media_source
        };
        if (data.crop && data.crop.width && data.crop.height) {
            Ext.apply(params, {
                sw: data.crop.width,
                sh: data.crop.height,
                sx: data.crop.x || 0,
                sy: data.crop.y || 0
            });
        }
        url = ImagePlus.generateThumbUrl(params);
    } else if (data.image && json.charAt(0) === '{') {
        // Show the first created crop or the original image. The value has no media source, so the media source of the
        // MIGX field is used, if it is known.
        var crop = Object.values(data.sizes || {}).find(function (size) {
            return size.image;
        });
        url = ImagePlus.util.thumbUrl(crop ? crop.image : data.image, columnSource, {w: 150});
    } else {
        // A plain image path, i.e. of a template variable value before Image+
        url = ImagePlus.util.thumbUrl(json, columnSource, {w: 150});
        cls = 'plain';
    }
    return '<img class="' + cls + '" src="' + Ext.util.Format.htmlEncode(url) + '" style="max-width:100%; height:auto;" />';
};

// Deprecated, the previous name is kept for existing MIGX and Collections configurations
ImagePlus.MIGX_Renderer = ImagePlus.ColumnRenderer;
