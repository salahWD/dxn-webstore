let gulp = require("gulp");
// let sass      = require("gulp-sass");
let sass = require('gulp-sass')(require('sass'));;
let minify = require("gulp-minify");
let concat = require("gulp-concat");
let maps = require("gulp-sourcemaps");
let prefixer = require("gulp-autoprefixer");

gulp.task("css", () => {
  return gulp.src("front/main.scss")
    .pipe(sass({ outputStyle: "compressed" }))
    .pipe(concat("main.css"))
    .pipe(prefixer("last 2 versions"))
    .pipe(minify())
    .pipe(maps.write('.'))
    .pipe(gulp.dest("./css/"))
});

gulp.task("js", () => {
  return gulp.src("front/js/*.js")
    .pipe(concat("all.js"))
    .pipe(minify())
    .pipe(gulp.dest("./js/"))
});

gulp.task("watch", () => {
  gulp.watch("front/**/*.scss", gulp.series("css"));
  gulp.watch("front/js/*.js", gulp.series("js"));
});