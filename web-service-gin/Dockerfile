# Stage 1: Build the Go application
FROM golang:1.27.3-alpine AS builder

WORKDIR /app

COPY go.mod go.sum ./

RUN go mod download

COPY main.go ./

RUN CGO_ENABLED=0 GOOS=linux go build -o task-api .


FROM alpine:3.23

WORKDIR /app

COPY --from=builder /app/task-api ./task-api

RUN addgroup -S appgroup && adduser -S appuser -G appgroup
USER appuser

EXPOSE 9000

CMD ["./task-api"]