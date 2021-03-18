let StaticServer = require("static-server");

let server = new StaticServer({
  rootPath: "./dist/",
  port: 80,
});

server.start(() => {
  console.log("Server Started At :" + server.port);
});