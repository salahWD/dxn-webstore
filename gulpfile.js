let gulp      = require("gulp");
let pug       = require("gulp-pug");
let sass      = require("gulp-sass");
let minify    = require("gulp-minify");
let concat    = require("gulp-concat");
let maps      = require("gulp-sourcemaps");
let reload    = require("gulp-livereload");
let prefixer  = require("gulp-autoprefixer");

gulp.task("html", () => {
  return gulp.src("front/*.pug")
  .pipe(pug({pretty: true}))
  .pipe(gulp.dest("dist"))
  .pipe(reload())
});


gulp.task("css", () => {
  return gulp.src("front/main.scss")
  .pipe(sass({outputStyle: "compressed"}))
  .pipe(concat("main.css"))
  .pipe(prefixer("last 2 versions"))
  .pipe(minify())
  .pipe(maps.write('.'))
  .pipe(gulp.dest("dist/css/"))
  .pipe(reload())
});

gulp.task("js", () => {
  return gulp.src("front/js/*.js")
  .pipe(concat("all.js"))
  .pipe(minify())
  .pipe(gulp.dest("dist/js/"))
  .pipe(reload())
});

gulp.task("watch", () => {
  require("./server.js");
  reload.listen();
  gulp.watch("front/**/*.scss", gulp.series("css"));
  gulp.watch("front/**/*.pug", gulp.series("html"));
  gulp.watch("front/js/*.js", gulp.series("js"));
});