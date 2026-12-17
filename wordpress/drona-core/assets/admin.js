/* DRONA admin fields: photo pickers and repeatable rows. */
(function ($) {
  "use strict";

  /* ---------- Photos (one or many) ---------- */
  function syncMedia($box) {
    const ids = $box.find(".drona-media__list li").map(function () { return $(this).data("id"); }).get();
    $box.find('input[type="hidden"]').val(ids.join(","));
  }

  $(document).on("click", ".drona-media__add", function (e) {
    e.preventDefault();
    const $box = $(this).closest(".drona-media");
    const multiple = $box.data("multiple") === 1;
    const frame = wp.media({ title: multiple ? "Add photos" : "Choose a photo", multiple: multiple ? "add" : false, library: { type: "image" } });
    frame.on("select", function () {
      const $list = $box.find(".drona-media__list");
      if (!multiple) $list.empty();
      frame.state().get("selection").each(function (att) {
        const a = att.toJSON();
        if ($list.find('li[data-id="' + a.id + '"]').length) return;
        const src = (a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url);
        $list.append('<li data-id="' + a.id + '"><img src="' + src + '" alt=""><button type="button" class="drona-media__remove" aria-label="Remove">×</button></li>');
      });
      syncMedia($box);
    });
    frame.open();
  });

  $(document).on("click", ".drona-media__remove", function (e) {
    e.preventDefault();
    const $box = $(this).closest(".drona-media");
    $(this).closest("li").remove();
    syncMedia($box);
  });

  function sortableMedia($scope) {
    $scope.find(".drona-media[data-multiple=1] .drona-media__list").sortable({
      update: function () { syncMedia($(this).closest(".drona-media")); }
    });
  }

  /* ---------- Repeatable rows ---------- */
  // Field names carry the row index (drona[days][3][title]); renumber after
  // every add, remove or move so the saved order is the order on screen.
  function reindex($rep) {
    const base = $rep.data("name");
    const esc = base.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
    const re = new RegExp("^" + esc + "\\[[^\\]]*\\]");
    $rep.children(".drona-repeater__rows").children(".drona-row").each(function (i) {
      $(this).find("[name]").each(function () {
        this.name = this.name.replace(re, base + "[" + i + "]");
      });
    });
  }

  $(document).on("click", ".drona-repeater__add", function (e) {
    e.preventDefault();
    const $rep = $(this).closest(".drona-repeater");
    const tpl = $rep.children("template.drona-repeater__tpl")[0];
    const $row = $(tpl.content.cloneNode(true)).children(".drona-row");
    $rep.children(".drona-repeater__rows").append($row);
    reindex($rep);
    sortableMedia($row);
    $row.find("input, textarea, select").first().trigger("focus");
  });

  $(document).on("click", ".drona-row__remove", function (e) {
    e.preventDefault();
    if (!window.confirm("Remove this row?")) return;
    const $rep = $(this).closest(".drona-repeater");
    $(this).closest(".drona-row").remove();
    reindex($rep);
  });

  $(document).on("click", ".drona-row__up, .drona-row__down", function (e) {
    e.preventDefault();
    const $row = $(this).closest(".drona-row");
    if ($(this).hasClass("drona-row__up")) $row.prev(".drona-row").before($row);
    else $row.next(".drona-row").after($row);
    reindex($row.closest(".drona-repeater"));
  });

  $(function () {
    sortableMedia($(document));
    $(".drona-repeater__rows").sortable({
      handle: ".drona-row__handle",
      items: "> .drona-row",
      update: function () { reindex($(this).closest(".drona-repeater")); }
    });
  });
})(jQuery);
