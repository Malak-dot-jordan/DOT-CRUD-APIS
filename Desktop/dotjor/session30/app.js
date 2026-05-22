const express = require('express');
const userRouter = require('./routers/users.route');
const postRouter = require('./routers/posts.route');
const roleRouter = require('./routers/roles.route');
const cors = require("cors");
const morgan = require("morgan");

require("dotenv").config();
require("./models/db")



const app = express();
const port = 8000;

app.use(express.json());
app.use(cors());
app.use(morgan("dev"));


console.log(process.env.SALT);

app.use("/api/v1/users",userRouter);
app.use("/api/v1/posts",postRouter);
app.use("/api/v1/roles",roleRouter);



app.listen(port,()=>{

    console.log('Our sever is running on PORT ' + port)
})
